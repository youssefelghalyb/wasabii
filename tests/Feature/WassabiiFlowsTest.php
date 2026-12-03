<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Modules\Core\Enums\UserRole;
use Modules\Core\Mail\ChangeRequestSubmittedMail;
use Modules\Core\Mail\InquiryAutoReplyMail;
use Modules\Core\Mail\InquiryReceivedMail;
use Modules\Core\Mail\InvoiceIssuedMail;
use Modules\Core\Mail\PaymentReceivedMail;
use Modules\Core\Mail\ResetPasswordMail;
use Modules\Core\Mail\WelcomeMail;
use Modules\Core\Models\Client;
use Modules\Core\Models\Inquiry;
use Modules\Core\Models\Invoice;
use Modules\Core\Models\Project;
use Modules\Core\Services\ClientService;
use Modules\Core\Services\InvoiceService;
use Modules\Core\Services\PaymentService;
use Modules\Core\Services\ProjectPlanService;
use Modules\Core\Services\ProjectService;
use Tests\TestCase;

class WassabiiFlowsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::Admin]);
    }

    private function clientWithUser(): array
    {
        $client = Client::create(['company' => 'Acme', 'contact_name' => 'Ann Lee', 'email' => 'ann@acme.test', 'service_type' => 'software', 'status' => 'active']);
        $user = User::factory()->create(['role' => UserRole::Client, 'client_id' => $client->id]);

        return [$client, $user];
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/about', '/services', '/projects', '/contact', '/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_contact_form_stores_inquiry_and_sends_emails(): void
    {
        Mail::fake();
        $this->admin();

        $this->post('/contact', ['name' => 'Jo', 'email' => 'jo@example.com', 'need' => 'Studio', 'details' => 'Need a podcast studio for March.'])
            ->assertRedirect(route('website.contact'));

        $this->assertDatabaseHas('inquiries', ['email' => 'jo@example.com', 'status' => 'new']);
        Mail::assertSent(InquiryReceivedMail::class);
        Mail::assertSent(InquiryAutoReplyMail::class);
    }

    public function test_contact_honeypot_is_ignored(): void
    {
        Mail::fake();
        $this->post('/contact', ['name' => 'Bot', 'email' => 'bot@example.com', 'need' => 'Software', 'details' => 'spam spam spam spam', 'website' => 'http://spam'])->assertRedirect();
        $this->assertSame(0, Inquiry::count());
    }

    public function test_guests_and_wrong_roles_are_blocked(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/portal')->assertRedirect('/login');

        [, $clientUser] = $this->clientWithUser();
        $this->actingAs($clientUser)->get('/admin')->assertForbidden();
        $this->actingAs($this->admin())->get('/portal')->assertForbidden();
    }

    public function test_login_redirects_by_role(): void
    {
        [, $clientUser] = $this->clientWithUser();
        $this->post('/login', ['email' => $clientUser->email, 'password' => 'password'])->assertRedirect('/portal');
        auth()->logout();

        $admin = $this->admin();
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin');
    }

    public function test_creating_a_client_opens_portal_and_sends_invitation(): void
    {
        Mail::fake();

        $client = app(ClientService::class)->create(['company' => 'Zed', 'contact_name' => 'Zoe Z', 'email' => 'zoe@zed.test', 'service_type' => 'studio', 'status' => 'active']);

        $user = User::where('email', 'zoe@zed.test')->first();
        $this->assertSame($client->id, $user->client_id);
        $this->assertTrue($user->isClient());
        Mail::assertSent(WelcomeMail::class, fn ($m) => str_contains($m->url, 'reset-password'));
    }

    public function test_project_progress_follows_tasks_and_phases(): void
    {
        Mail::fake();
        [$client] = $this->clientWithUser();
        $project = app(ProjectService::class)->create(['client_id' => $client->id, 'title' => 'App', 'type' => 'software', 'status' => 'active'], true, true);
        $plan = app(ProjectPlanService::class);

        $this->assertCount(5, $project->phases);
        $phase = $project->phases->first();
        $a = $plan->addTask($project, ['title' => 'A', 'phase_id' => $phase->id, 'status' => 'todo', 'priority' => 'medium']);
        $plan->addTask($project, ['title' => 'B', 'phase_id' => $phase->id, 'status' => 'todo', 'priority' => 'medium']);

        $plan->updateTask($a, ['status' => 'done']);
        $this->assertSame(50, $project->fresh()->progress);

        $plan->updateTask($project->tasks()->where('title', 'B')->first(), ['status' => 'done']);
        $this->assertSame(100, $project->fresh()->progress);
        $this->assertSame('completed', $phase->fresh()->status->value);
    }

    public function test_invoice_totals_payments_and_status(): void
    {
        Mail::fake();
        [$client] = $this->clientWithUser();
        $admin = $this->admin();
        $invoices = app(InvoiceService::class);

        $invoice = $invoices->create(
            ['client_id' => $client->id, 'issue_date' => today(), 'due_date' => today()->addDays(14), 'tax_rate' => 10],
            [['description' => 'Design', 'quantity' => 2, 'unit_price' => 500], ['description' => 'Dev', 'quantity' => 1, 'unit_price' => 1000]],
        );
        $this->assertEquals(2000, $invoice->subtotal);
        $this->assertEquals(2200, $invoice->total);
        $this->assertSame('draft', $invoice->status->value);

        $invoices->send($invoice);
        Mail::assertSent(InvoiceIssuedMail::class);

        $payments = app(PaymentService::class);
        $payments->record($invoice->fresh(), $admin, ['amount' => 1000, 'method' => 'bank_transfer', 'paid_at' => today()]);
        $this->assertSame('partial', $invoice->fresh()->status->value);

        $payments->record($invoice->fresh(), $admin, ['amount' => 1200, 'method' => 'cash', 'paid_at' => today()]);
        $invoice = $invoice->fresh();
        $this->assertSame('paid', $invoice->status->value);
        $this->assertNotNull($invoice->paid_at);
        Mail::assertSent(PaymentReceivedMail::class, 2);
    }

    public function test_numbers_are_sequential_and_overdue_command_flags_late_invoices(): void
    {
        [$client] = $this->clientWithUser();
        $svc = app(InvoiceService::class);
        $a = $svc->create(['client_id' => $client->id, 'issue_date' => today()->subDays(30), 'due_date' => today()->subDays(5), 'status' => 'sent'], [['description' => 'x', 'quantity' => 1, 'unit_price' => 10]]);
        $b = $svc->create(['client_id' => $client->id, 'issue_date' => today(), 'due_date' => today()->addDays(5)], [['description' => 'x', 'quantity' => 1, 'unit_price' => 10]]);

        $this->assertNotSame($a->number, $b->number);
        $this->artisan('wasabii:mark-overdue')->assertSuccessful();
        $this->assertSame('overdue', $a->fresh()->status->value);
        $this->assertSame('draft', $b->fresh()->status->value);
    }

    public function test_client_sees_only_own_data_and_can_submit_request(): void
    {
        Mail::fake();
        $this->admin();
        [$client, $user] = $this->clientWithUser();
        $mine = Project::create(['client_id' => $client->id, 'title' => 'Mine', 'type' => 'software', 'status' => 'active']);
        $other = Client::create(['company' => 'Other', 'contact_name' => 'O', 'email' => 'o@o.test', 'service_type' => 'software', 'status' => 'active']);
        $theirs = Project::create(['client_id' => $other->id, 'title' => 'Theirs', 'type' => 'software', 'status' => 'active']);
        $draft = Invoice::create(['client_id' => $client->id, 'number' => 'D-1', 'status' => 'draft', 'issue_date' => today(), 'due_date' => today()]);

        $this->actingAs($user);
        $this->get('/portal/projects/'.$mine->slug)->assertOk();
        $this->get('/portal/projects/'.$theirs->slug)->assertNotFound();
        $this->get('/portal/invoices/'.$draft->id)->assertNotFound();

        $this->post('/portal/projects/'.$mine->slug.'/requests', ['title' => 'Add export', 'description' => 'Please add a CSV export.', 'type' => 'change', 'priority' => 'high'])->assertRedirect();
        $this->assertDatabaseHas('change_requests', ['project_id' => $mine->id, 'title' => 'Add export', 'status' => 'pending']);
        Mail::assertSent(ChangeRequestSubmittedMail::class);

        $this->post('/portal/projects/'.$theirs->slug.'/requests', ['title' => 'x', 'description' => 'hack attempt xx', 'type' => 'change', 'priority' => 'high'])->assertNotFound();
    }

    public function test_admin_can_manage_showcase_and_team_member_cannot_manage_team(): void
    {
        $this->actingAs($this->admin())->post('/admin/showcase', ['title' => 'Demo App', 'category' => 'software', 'summary' => 'A demo.', 'tags' => 'a, b', 'is_published' => 1])->assertRedirect();
        $this->assertDatabaseHas('showcase_projects', ['slug' => 'demo-app']);
        $this->get('/projects')->assertSee('Demo App');

        auth()->logout();
        $team = User::factory()->create(['role' => UserRole::Team]);
        $this->actingAs($team)->get('/admin/team')->assertForbidden();
        $this->get('/admin/projects')->assertOk();
    }

    public function test_password_reset_email_uses_branded_template(): void
    {
        Mail::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
        Mail::assertSent(ResetPasswordMail::class);
    }
}
