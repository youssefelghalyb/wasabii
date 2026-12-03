@php
    $clientId = auth()->user()->client_id;
    $openReq = \Modules\Core\Models\ChangeRequest::whereIn('project_id', \Modules\Core\Models\Project::where('client_id', $clientId)->select('id'))->whereIn('status', ['approved', 'in_progress'])->count();
    $due = \Modules\Core\Models\Invoice::where('client_id', $clientId)->whereIn('status', ['sent', 'partial', 'overdue'])->count();
    $items = [
        ['client.dashboard', 'Overview', 'home', 'client.dashboard', null],
        ['client.projects.index', 'My projects', 'folder', 'client.projects.*', null],
        ['client.requests.index', 'Requests', 'chat', 'client.requests.*', null],
        ['client.invoices.index', 'Invoices', 'receipt', 'client.invoices.*', $due],
        ['client.payments.index', 'Payments', 'card', 'client.payments.*', null],
    ];
@endphp
@foreach($items as [$route, $label, $icon, $match, $count])
    <a href="{{ route($route) }}" @class(['side-link', 'active' => request()->routeIs($match)])><x-core::icon :name="$icon" /> {{ $label }} @if($count)<span class="side-count">{{ $count }}</span>@endif</a>
@endforeach
<p class="side-label">Need help?</p>
<a href="mailto:{{ config('core.brand.email') }}" class="side-link"><x-core::icon name="mail" /> Contact the team</a>
