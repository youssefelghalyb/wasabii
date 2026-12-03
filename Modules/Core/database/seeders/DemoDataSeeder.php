<?php

namespace Modules\Core\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Core\Enums\UserRole;
use Modules\Core\Models\ChangeRequest;
use Modules\Core\Models\Client;
use Modules\Core\Models\Inquiry;
use Modules\Core\Models\Project;
use Modules\Core\Services\InvoiceService;
use Modules\Core\Services\ProjectService;

/** Local/demo content so every screen has something to show. Safe to re-run. */
class DemoDataSeeder extends Seeder
{
    public function run(InvoiceService $invoices, ProjectService $projects): void
    {
        if (Client::exists()) {
            return;
        }

        $pm = User::where('email', 'team@wassabii.test')->first();
        $admin = User::where('email', 'admin@wassabii.test')->first();

        /* ---------- Client 1: software ---------- */
        $acme = Client::create([
            'company' => 'Acme Logistics', 'contact_name' => 'Omar Hassan', 'email' => 'client@acme.test', 'phone' => '+20 100 555 0101',
            'website' => 'https://acme.example', 'service_type' => 'software', 'status' => 'active',
            'contract_reference' => 'CT-2026-014', 'contract_signed_at' => now()->subMonths(3),
        ]);
        User::updateOrCreate(['email' => 'client@acme.test'], [
            'name' => 'Omar Hassan', 'password' => 'password', 'role' => UserRole::Client, 'client_id' => $acme->id, 'is_active' => true, 'email_verified_at' => now(),
        ]);

        $erp = Project::create([
            'client_id' => $acme->id, 'manager_id' => $pm->id, 'title' => 'Fleet management ERP', 'type' => 'software', 'status' => 'active',
            'description' => "A web ERP covering vehicle inventory, driver scheduling, maintenance and invoicing, plus a driver mobile app.\n\nGoal: replace three spreadsheets and cut dispatch time in half.",
            'budget' => 48000, 'start_date' => now()->subMonths(3), 'due_date' => now()->addMonths(2),
        ]);
        $projects->applyTemplate($erp);
        $phases = $erp->phases()->get();
        $plan = [
            0 => [['Stakeholder workshops', 'done', -80], ['Requirements document', 'done', -70], ['Sign off scope', 'done', -66]],
            1 => [['Design system & UI kit', 'done', -50], ['Dispatch board prototype', 'done', -40], ['Driver app flows', 'done', -35]],
            2 => [['Vehicle & driver modules', 'done', -10], ['Maintenance scheduling', 'in_progress', 12], ['Invoicing module', 'in_progress', 20], ['Driver mobile app', 'todo', 35], ['Reports & exports', 'todo', 45]],
            3 => [['End-to-end testing', 'todo', 55], ['Security review', 'todo', 58]],
            4 => [['Deployment & data migration', 'todo', 68], ['Team training', 'todo', 72]],
        ];
        foreach ($plan as $pi => $tasks) {
            foreach ($tasks as $ti => [$title, $status, $offset]) {
                $erp->tasks()->create([
                    'phase_id' => $phases[$pi]->id, 'title' => $title, 'status' => $status, 'priority' => $ti === 0 ? 'high' : 'medium',
                    'due_date' => now()->addDays($offset), 'assignee_id' => $pm->id, 'position' => ($pi * 10) + $ti,
                    'completed_at' => $status === 'done' ? now()->addDays($offset) : null,
                ]);
            }
        }
        $erp->tasks()->create(['phase_id' => $phases[2]->id, 'title' => 'Internal: staging server hardening', 'status' => 'todo', 'priority' => 'low', 'visible_to_client' => false, 'position' => 99]);
        foreach ($phases as $i => $phase) {
            $phase->update(['status' => $i < 2 ? 'completed' : ($i === 2 ? 'in_progress' : 'pending'), 'start_date' => now()->subMonths(3)->addWeeks($i * 3), 'end_date' => now()->subMonths(3)->addWeeks($i * 3 + 3)]);
        }
        $projects->refreshProgress($erp);

        $erp->updates()->create(['user_id' => $pm->id, 'title' => 'Build phase is underway', 'body' => 'Vehicle and driver modules are live on staging. Maintenance scheduling is next — we will share a walkthrough link on Friday.']);
        $erp->updates()->create(['user_id' => $pm->id, 'title' => 'Design approved', 'body' => 'Thanks for the quick feedback on the dispatch board. The design is now locked and development has started.', 'created_at' => now()->subWeeks(5)]);

        ChangeRequest::create(['project_id' => $erp->id, 'user_id' => $acme->users()->first()->id, 'title' => 'Add WhatsApp notifications for drivers', 'description' => 'Drivers mostly use WhatsApp. Could dispatch notifications be sent there instead of email?', 'type' => 'change', 'priority' => 'high', 'status' => 'pending']);
        ChangeRequest::create(['project_id' => $erp->id, 'user_id' => $acme->users()->first()->id, 'title' => 'Export maintenance report to Excel', 'description' => 'Finance needs a monthly Excel export.', 'type' => 'update', 'priority' => 'medium', 'status' => 'approved', 'admin_response' => 'Approved — included in the Reports module at no extra cost.', 'responded_at' => now()->subDays(3)]);

        $this->invoice($invoices, $acme, $erp, 'Deposit — 30%', 14400, -75, 'paid');
        $this->invoice($invoices, $acme, $erp, 'Milestone 2 — Design & prototype', 12000, -30, 'partial');
        $this->invoice($invoices, $acme, $erp, 'Milestone 3 — Build (part 1)', 9600, -5, 'overdue');
        $this->invoice($invoices, $acme, $erp, 'Milestone 4 — Testing & launch', 12000, 10, 'sent');

        /* ---------- Client 2: studio ---------- */
        $north = Client::create([
            'company' => 'Northwind Podcast', 'contact_name' => 'Lina Mourad', 'email' => 'lina@northwind.test', 'phone' => '+20 100 555 0102',
            'service_type' => 'studio', 'status' => 'active', 'contract_reference' => 'CT-2026-021', 'contract_signed_at' => now()->subWeeks(5),
        ]);
        User::updateOrCreate(['email' => 'lina@northwind.test'], ['name' => 'Lina Mourad', 'password' => 'password', 'role' => UserRole::Client, 'client_id' => $north->id, 'is_active' => true]);
        $pod = Project::create([
            'client_id' => $north->id, 'manager_id' => $pm->id, 'title' => 'Season 1 — 12 episode podcast', 'type' => 'studio', 'status' => 'planning',
            'description' => 'Twelve weekly interview episodes recorded in Studio A, edited, mixed and delivered with cover art and clips.',
            'budget' => 9600, 'start_date' => now()->addWeeks(1), 'due_date' => now()->addMonths(4),
        ]);
        $projects->applyTemplate($pod);
        $first = $pod->phases()->first();
        foreach (['Format and episode list', 'Guest outreach schedule', 'Brand audio sting'] as $i => $title) {
            $pod->tasks()->create(['phase_id' => $first->id, 'title' => $title, 'status' => $i === 0 ? 'done' : 'in_progress', 'priority' => 'medium', 'due_date' => now()->addDays($i * 4 + 3), 'position' => $i, 'completed_at' => $i === 0 ? now() : null]);
        }
        $projects->refreshProgress($pod);
        $this->invoice($invoices, $north, $pod, 'Production deposit', 2400, -2, 'sent');

        /* ---------- Inquiries ---------- */
        Inquiry::create(['name' => 'Karim Adel', 'email' => 'karim@example.com', 'need' => 'Software', 'details' => "We run 4 clinics and need a booking app for patients plus a small admin panel.\nLooking to launch in Q2.", 'status' => 'new']);
        Inquiry::create(['name' => 'Mona Fathy', 'email' => 'mona@example.com', 'need' => 'Studio', 'details' => 'Looking to rent the podcast studio for a 6-session course recording in March.', 'status' => 'read']);

        $erp->logActivity('Project created', $admin->id);
    }

    private function invoice(InvoiceService $svc, Client $client, Project $project, string $label, float $amount, int $dueOffset, string $state): void
    {
        $invoice = $svc->create([
            'client_id' => $client->id, 'project_id' => $project->id, 'issue_date' => now()->addDays($dueOffset - 14), 'due_date' => now()->addDays($dueOffset),
            'tax_rate' => 0, 'status' => 'sent', 'notes' => 'Thank you for your business.',
        ], [['description' => $label, 'quantity' => 1, 'unit_price' => $amount]]);

        $paid = match ($state) {
            'paid' => $amount, 'partial' => round($amount / 2, 2), default => 0
        };
        if ($paid > 0) {
            $invoice->payments()->create(['amount' => $paid, 'method' => 'bank_transfer', 'reference' => 'TRX-'.random_int(10000, 99999), 'paid_at' => now()->addDays($dueOffset - 6)]);
        }
        $svc->refreshStatus($invoice->refresh());
    }
}
