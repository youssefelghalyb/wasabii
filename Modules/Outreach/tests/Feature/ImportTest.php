<?php

namespace Modules\Outreach\Tests\Feature;

use Illuminate\Http\UploadedFile;
use Modules\Outreach\Enums\CampaignStatus;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Models\OutreachImport;
use Modules\Outreach\Services\ImportService;
use Modules\Outreach\Support\UrlGuard;

class ImportTest extends OutreachTestCase
{
    private function csv(string $content, string $name = 'companies.csv'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $content);
    }

    public function test_valid_and_invalid_rows_are_reported_with_row_numbers(): void
    {
        $csv = "company_name,contact_name,email,website,industry,country,notes\n"
            ."Acme,Jane,jane@acme.com,acme.com,Plumbing,UK,ok\n"
            .",Nobody,nobody@x.com,,,,\n"
            ."Bad Email Co,Bob,not-an-email,,,,\n"
            ."Bad Site,Sue,sue@bad.com,http://,,,\n";

        $import = app(ImportService::class)->preview($this->csv($csv), null);

        $this->assertSame(4, $import->total_rows);
        $this->assertSame(1, $import->valid_rows);
        $this->assertSame(3, $import->invalid_rows);
        $rows = $import->rows;
        $this->assertSame([2, 3, 4, 5], $rows->pluck('row_number')->all());
        $this->assertArrayHasKey('company_name', $rows[1]->errors);
        $this->assertArrayHasKey('email', $rows[2]->errors);
        $this->assertArrayHasKey('website', $rows[3]->errors);
        // Invalid rows are kept, not discarded, and are never preselected.
        $this->assertFalse($rows[1]->selected);
        $this->assertTrue($rows[0]->selected);
    }

    public function test_only_company_name_and_email_are_required(): void
    {
        $import = app(ImportService::class)->preview($this->csv("company_name,email\nAcme,a@acme.com\n"), null);

        $this->assertSame(1, $import->valid_rows);
    }

    public function test_missing_required_columns_is_rejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        app(ImportService::class)->preview($this->csv("name,phone\nAcme,123\n"), null);
    }

    public function test_website_normalisation(): void
    {
        $this->assertSame('https://acme.com', UrlGuard::normalizeWebsite('ACME.com/'));
        $this->assertSame('http://www.acme.com/shop', UrlGuard::normalizeWebsite('http://www.Acme.com/shop/'));
        $this->assertSame('acme.com', UrlGuard::domain('https://www.acme.com/about'));
        $this->assertNull(UrlGuard::normalizeWebsite('javascript:alert(1)'));
        $this->assertNull(UrlGuard::normalizeWebsite('not a domain'));
    }

    public function test_duplicates_in_file_and_database_are_flagged(): void
    {
        $existing = $this->company();

        $csv = "company_name,email,website\nAcme Two,jane@acme-plumbing.example,\nNew Co,new@new.com,new.com\nNew Co Again,new@new.com,\nOther,o@o.com,https://www.new.com\nSite Dup,s@s.com,acme-plumbing.example\n";
        $import = app(ImportService::class)->preview($this->csv($csv), null);

        $this->assertSame(4, $import->duplicate_rows);
        $this->assertSame(['Email already exists in another campaign', null, 'Duplicate email earlier in this file', 'Duplicate website earlier in this file', 'Website already exists in another campaign'], $import->rows->pluck('duplicate_reason')->all());
        $this->assertFalse($import->rows[0]->selected);
        $this->assertTrue($import->rows[1]->selected);
    }

    public function test_formula_injection_is_neutralised(): void
    {
        $csv = "company_name,email,notes\n\"=HYPERLINK(\"\"http://evil\"\")\",a@a.com,\"@SUM(1+1)\"\n";
        $row = app(ImportService::class)->preview($this->csv($csv), null)->rows[0];

        $this->assertStringStartsWith("'=", $row->data['company_name']);
        $this->assertStringStartsWith("'@", $row->data['notes']);
    }

    public function test_sample_template_downloads_and_round_trips(): void
    {
        $this->actingAs($this->staff());
        $response = $this->get(route('admin.outreach.imports.sample'))->assertOk();

        $path = sys_get_temp_dir().'/sample-'.uniqid().'.xlsx';
        file_put_contents($path, $response->streamedContent());
        $file = new UploadedFile($path, 'sample.xlsx', null, null, true);

        $import = app(ImportService::class)->preview($file, null);
        $this->assertSame(2, $import->valid_rows);
        @unlink($path);
    }

    public function test_upload_validation_rejects_wrong_file_types(): void
    {
        $this->actingAs($this->staff());
        $this->post(route('admin.outreach.imports.store'), ['file' => UploadedFile::fake()->create('evil.php', 5, 'text/x-php')])->assertSessionHasErrors('file');
        $this->post(route('admin.outreach.imports.store'), [])->assertSessionHasErrors('file');
    }

    public function test_confirm_creates_campaign_companies_and_runs_pipeline(): void
    {
        $this->actingAs($admin = $this->staff());
        $this->fetcher->pages['https://acme.com'] = '<html><head><title>Acme</title></head><body><h1>Acme Plumbing</h1><p>We fix boilers.</p></body></html>';

        $csv = "company_name,contact_name,email,website\nAcme,Jane,jane@acme.com,acme.com\nSkip Me,Bob,bob@skip.com,\n";
        $this->post(route('admin.outreach.imports.store'), ['file' => $this->csv($csv)])->assertRedirect();
        $import = OutreachImport::first();
        $first = $import->rows->first();

        $this->post(route('admin.outreach.imports.confirm', $import), ['name' => 'Batch 1', 'rows' => [$first->id]])->assertRedirect();

        $this->assertSame(1, OutreachCompany::count());
        $company = OutreachCompany::first();
        $this->assertSame('acme.com', $company->domain);
        $this->assertSame('jane@acme.com', $company->primaryContact->email);
        // Sync queue: research -> landing page -> email draft all completed.
        $this->assertSame('completed', $company->fresh()->research_status->value);
        $this->assertSame('completed', $company->fresh()->landing_status->value);
        $this->assertSame('draft', $company->fresh()->email_status->value);
        $this->assertSame(CampaignStatus::ReadyForReview, $company->campaign->fresh()->status);
    }

    public function test_confirm_requires_a_valid_selection(): void
    {
        $this->actingAs($this->staff());
        $import = app(ImportService::class)->preview($this->csv("company_name,email\n,bad\n"), null);

        $this->post(route('admin.outreach.imports.confirm', $import), ['name' => 'X', 'rows' => [$import->rows[0]->id]])->assertSessionHasErrors('rows');
        $this->assertSame(0, OutreachCompany::count());
    }
}
