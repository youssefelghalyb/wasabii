<?php

namespace Modules\Core\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Modules\Core\Enums\ChangeRequestStatus;
use Modules\Core\Enums\InquiryStatus;
use Modules\Core\Enums\InvoiceStatus;
use Modules\Core\Enums\ProjectStatus;
use Modules\Core\Enums\TaskStatus;
use Modules\Core\Models\Activity;
use Modules\Core\Models\ChangeRequest;
use Modules\Core\Models\Client;
use Modules\Core\Models\Inquiry;
use Modules\Core\Models\Invoice;
use Modules\Core\Models\Payment;
use Modules\Core\Models\Project;
use Modules\Core\Models\ProjectTask;
use Modules\Core\Models\ProjectUpdate;

class DashboardService extends Service
{
    /** @return array<string, mixed> */
    public function admin(): array
    {
        $open = [ProjectStatus::Planning->value, ProjectStatus::Active->value, ProjectStatus::OnHold->value];

        return [
            'stats' => [
                'clients' => Client::where('status', 'active')->count(),
                'projects' => Project::whereIn('status', $open)->count(),
                'outstanding' => (float) Invoice::whereIn('status', [InvoiceStatus::Sent->value, InvoiceStatus::Partial->value, InvoiceStatus::Overdue->value])
                    ->selectRaw('COALESCE(SUM(total - amount_paid),0) as due')->value('due'),
                'revenue' => (float) Payment::whereYear('paid_at', now()->year)->sum('amount'),
                'new_inquiries' => Inquiry::where('status', InquiryStatus::New->value)->count(),
                'pending_requests' => ChangeRequest::where('status', ChangeRequestStatus::Pending->value)->count(),
                'overdue_invoices' => Invoice::where('status', InvoiceStatus::Overdue->value)->count(),
            ],
            'revenue_chart' => $this->monthlyRevenue(),
            'projects' => Project::with('client')->whereIn('status', $open)->orderBy('due_date')->limit(6)->get(),
            'requests' => ChangeRequest::with('project.client')->where('status', 'pending')->latest()->limit(5)->get(),
            'inquiries' => Inquiry::where('status', 'new')->latest()->limit(5)->get(),
            'invoices' => Invoice::with('client')->whereIn('status', ['overdue', 'sent', 'partial'])->orderBy('due_date')->limit(5)->get(),
            'activity' => Activity::with('user')->latest()->limit(8)->get(),
            'overdue_tasks' => ProjectTask::with('project')->where('status', '!=', TaskStatus::Done->value)
                ->whereDate('due_date', '<', today())->orderBy('due_date')->limit(5)->get(),
        ];
    }

    /** @return array<string, mixed> */
    public function client(Client $client): array
    {
        $projects = Project::forClient($client)->with(['phases.tasks', 'manager'])->latest()->get();

        return [
            'projects' => $projects,
            'active_projects' => $projects->filter(fn ($p) => $p->status->isOpen()),
            'invoices' => Invoice::forClient($client)->visibleToClient()->with('project')->latest('issue_date')->get(),
            'outstanding' => $client->outstandingBalance(),
            'paid_total' => (float) $client->payments()->sum('amount'),
            'requests' => ChangeRequest::whereIn('project_id', $projects->pluck('id'))->with('project')->latest()->limit(5)->get(),
            'open_requests' => ChangeRequest::whereIn('project_id', $projects->pluck('id'))
                ->whereIn('status', ['pending', 'approved', 'in_progress'])->count(),
            'updates' => ProjectUpdate::whereIn('project_id', $projects->pluck('id'))
                ->with(['project', 'author'])->latest()->limit(5)->get(),
            'upcoming_tasks' => ProjectTask::with('project')->whereIn('project_id', $projects->pluck('id'))
                ->where('visible_to_client', true)->where('status', '!=', 'done')
                ->whereNotNull('due_date')->orderBy('due_date')->limit(5)->get(),
        ];
    }

    /** Revenue received per month for the trailing 6 months. @return Collection<int, array{label: string, total: float}> */
    public function monthlyRevenue(int $months = 6): Collection
    {
        $start = now()->startOfMonth()->subMonths($months - 1);
        $rows = Payment::where('paid_at', '>=', $start)->get(['amount', 'paid_at'])
            ->groupBy(fn ($p) => Carbon::parse($p->paid_at)->format('Y-m'));

        return collect(range(0, $months - 1))->map(function ($i) use ($start, $rows) {
            $month = $start->copy()->addMonths($i);

            return [
                'label' => $month->format('M'),
                'total' => (float) ($rows[$month->format('Y-m')] ?? collect())->sum('amount'),
            ];
        });
    }
}
