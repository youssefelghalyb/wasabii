<?php

namespace Modules\Outreach\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Models\OutreachContact;
use Modules\Outreach\Models\OutreachImport;
use Modules\Outreach\Models\OutreachImportRow;
use Modules\Outreach\Support\CellSanitizer;
use Modules\Outreach\Support\UrlGuard;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ImportService
{
    public const COLUMNS = ['company_name', 'contact_name', 'email', 'website', 'industry', 'country', 'notes'];

    private const ALIASES = [
        'company' => 'company_name', 'name' => 'company_name', 'companyname' => 'company_name', 'business' => 'company_name', 'organisation' => 'company_name', 'organization' => 'company_name',
        'contact' => 'contact_name', 'contactname' => 'contact_name', 'person' => 'contact_name',
        'e_mail' => 'email', 'email_address' => 'email', 'mail' => 'email',
        'url' => 'website', 'site' => 'website', 'web' => 'website', 'domain' => 'website',
        'sector' => 'industry', 'category' => 'industry', 'note' => 'notes', 'comments' => 'notes',
    ];

    /** Parse + validate the upload and store a preview. Nothing is created until confirm(). */
    public function preview(UploadedFile $file, ?int $userId): OutreachImport
    {
        $rows = $this->readRows($file);
        if (count($rows) > config('outreach.import.max_rows')) {
            throw new \InvalidArgumentException('The file has more than '.config('outreach.import.max_rows').' rows. Split it into smaller files.');
        }

        return DB::transaction(function () use ($rows, $file, $userId) {
            $import = OutreachImport::create(['user_id' => $userId, 'original_filename' => mb_substr($file->getClientOriginalName(), 0, 200), 'status' => 'preview']);
            $seenEmails = [];
            $seenDomains = [];
            $valid = $invalid = $dups = 0;
            $batch = [];

            foreach ($rows as $n => $data) {
                $errors = $this->validateRow($data);
                $reason = null;
                if (! $errors) {
                    $reason = $this->duplicateReason($data, $seenEmails, $seenDomains);
                    $seenEmails[mb_strtolower($data['email'])] = true;
                    if ($data['website']) {
                        $seenDomains[UrlGuard::domain($data['website'])] = true;
                    }
                }
                $isValid = ! $errors;
                $isDup = $reason !== null;
                $isValid ? $valid++ : $invalid++;
                $dups += $isDup ? 1 : 0;

                $batch[] = [
                    'import_id' => $import->id, 'row_number' => $n, 'data' => json_encode($data), 'errors' => $errors ? json_encode($errors) : null,
                    'is_valid' => $isValid, 'is_duplicate' => $isDup, 'duplicate_reason' => $reason,
                    'selected' => $isValid && ! $isDup, 'created_at' => now(), 'updated_at' => now(),
                ];
            }
            foreach (array_chunk($batch, 200) as $chunk) {
                OutreachImportRow::insert($chunk);
            }
            $import->update(['total_rows' => count($rows), 'valid_rows' => $valid, 'invalid_rows' => $invalid, 'duplicate_rows' => $dups]);

            return $import;
        });
    }

    /** @return array<int, array<string, ?string>> keyed by spreadsheet row number */
    public function readRows(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, ['xlsx', 'xls', 'csv'], true)) {
            throw new \InvalidArgumentException('Only .xlsx, .xls and .csv files are supported.');
        }

        $reader = IOFactory::createReader(ucfirst($ext === 'csv' ? 'Csv' : ($ext === 'xls' ? 'Xls' : 'Xlsx')));
        $reader->setReadDataOnly(true);
        if ($ext === 'csv' && method_exists($reader, 'setInputEncoding')) {
            $reader->setInputEncoding('UTF-8');
        }
        try {
            $sheet = $reader->load($file->getRealPath())->getActiveSheet();
            $grid = $sheet->toArray(null, false, false, false);
        } catch (\Throwable) {
            throw new \InvalidArgumentException('The file could not be read. Make sure it is a valid spreadsheet.');
        }

        $headerRow = null;
        $map = [];
        foreach ($grid as $i => $cells) {
            if (collect($cells)->filter(fn ($c) => filled($c))->isEmpty()) {
                continue;
            }
            foreach ($cells as $col => $label) {
                $key = $this->headerKey((string) $label);
                if ($key) {
                    $map[$col] = $key;
                }
            }
            $headerRow = $i;
            break;
        }
        if ($headerRow === null || ! in_array('company_name', $map, true) || ! in_array('email', $map, true)) {
            throw new \InvalidArgumentException('The first row must contain headers including company_name and email. Download the sample template for the expected format.');
        }

        $out = [];
        foreach ($grid as $i => $cells) {
            if ($i <= $headerRow || collect($cells)->filter(fn ($c) => filled($c))->isEmpty()) {
                continue;
            }
            $row = array_fill_keys(self::COLUMNS, null);
            foreach ($map as $col => $key) {
                $row[$key] ??= null;
                $row[$key] = CellSanitizer::clean($cells[$col] ?? null, $key === 'notes' ? 1500 : 300) ?? $row[$key];
            }
            $out[$i + 1] = $row; // human row number as shown in Excel
        }

        return $out;
    }

    /** @return array<string, string> field => message */
    public function validateRow(array $d): array
    {
        $e = [];
        if (blank($d['company_name'])) {
            $e['company_name'] = 'Company name is required.';
        }
        if (blank($d['email'])) {
            $e['email'] = 'Email is required.';
        } elseif (! filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 254) {
            $e['email'] = 'Email address is not valid.';
        }
        if (filled($d['website']) && UrlGuard::normalizeWebsite($d['website']) === null) {
            $e['website'] = 'Website is not a valid domain or URL.';
        }

        return $e;
    }

    private function duplicateReason(array $d, array $seenEmails, array $seenDomains): ?string
    {
        $email = mb_strtolower($d['email']);
        $domain = $d['website'] ? UrlGuard::domain($d['website']) : null;

        if (isset($seenEmails[$email])) {
            return 'Duplicate email earlier in this file';
        }
        if ($domain && isset($seenDomains[$domain])) {
            return 'Duplicate website earlier in this file';
        }
        if (OutreachContact::whereHas('company')->where('email', $email)->exists()) {
            return 'Email already exists in another campaign';
        }
        if ($domain && OutreachCompany::where('domain', $domain)->exists()) {
            return 'Website already exists in another campaign';
        }

        return null;
    }

    private function headerKey(string $label): ?string
    {
        $k = trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($label)), '_');
        $k = self::ALIASES[$k] ?? $k;

        return in_array($k, self::COLUMNS, true) ? $k : null;
    }

    /** Build the sample XLSX template. */
    public function sampleTemplate(string $path): void
    {
        $sheet = ($book = new Spreadsheet)->getActiveSheet();
        $sheet->fromArray([
            self::COLUMNS,
            ['Acme Plumbing Ltd', 'Jane Doe', 'jane@acme-plumbing.example', 'acme-plumbing.example', 'Plumbing', 'United Kingdom', 'Family run, 20 years in business'],
            ['Bright Dental', 'Omar Hassan', 'omar@brightdental.example', 'https://www.brightdental.example', 'Healthcare', 'Egypt', ''],
        ]);
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        foreach (range('A', 'G') as $c) {
            $sheet->getColumnDimension($c)->setWidth(26);
        }
        (new Xlsx($book))->save($path);
    }
}
