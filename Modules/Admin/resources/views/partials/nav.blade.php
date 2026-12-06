@php
    $items = [
        ['admin.dashboard', 'Overview', 'home', 'admin.dashboard', null],
        ['admin.clients.index', 'Clients', 'users', 'admin.clients.*', null],
        ['admin.projects.index', 'Projects', 'folder', 'admin.projects.*', null],
        ['admin.requests.index', 'Requests', 'chat', 'admin.requests.*', \Modules\Core\Models\ChangeRequest::where('status', 'pending')->count()],
        ['admin.invoices.index', 'Invoices', 'receipt', 'admin.invoices.*', null],
        ['admin.payments.index', 'Payments', 'card', 'admin.payments.*', null],
    ];
    $site = [
        ['admin.inquiries.index', 'Inquiries', 'inbox', 'admin.inquiries.*', \Modules\Core\Models\Inquiry::where('status', 'new')->count()],
        ['admin.showcase.index', 'Website projects', 'image', 'admin.showcase.*', null],
    ];
@endphp
@foreach($items as [$route, $label, $icon, $match, $count])
    <a href="{{ route($route) }}" @class(['side-link', 'active' => request()->routeIs($match)])><x-core::icon :name="$icon" /> {{ $label }} @if($count)<span class="side-count">{{ $count }}</span>@endif</a>
@endforeach
<p class="side-label">AI Outreach</p>
<a href="{{ route('admin.outreach.dashboard') }}" @class(['side-link', 'active' => request()->routeIs('admin.outreach.*')])><x-core::icon name="sparkle" /> Outreach</a>
<p class="side-label">Website</p>
@foreach($site as [$route, $label, $icon, $match, $count])
    <a href="{{ route($route) }}" @class(['side-link', 'active' => request()->routeIs($match)])><x-core::icon :name="$icon" /> {{ $label }} @if($count)<span class="side-count">{{ $count }}</span>@endif</a>
@endforeach
@if(auth()->user()->isAdmin())
<p class="side-label">Workspace</p>
<a href="{{ route('admin.team.index') }}" @class(['side-link', 'active' => request()->routeIs('admin.team.*')])><x-core::icon name="user" /> Team</a>
@endif
