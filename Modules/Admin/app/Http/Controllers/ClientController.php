<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\Admin\Http\Requests\ClientRequest;
use Modules\Core\Enums\ClientStatus;
use Modules\Core\Models\Client;
use Modules\Core\Services\ClientService;

class ClientController extends Controller
{
    public function __construct(private ClientService $clients) {}

    public function index(Request $request)
    {
        $clients = Client::withCount(['projects', 'users'])
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('company', 'like', "%$s%")->orWhere('contact_name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(15)->withQueryString();

        return view('admin::clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin::clients.form', ['client' => new Client(['status' => ClientStatus::Active, 'service_type' => 'software'])]);
    }

    public function store(ClientRequest $request)
    {
        $client = $this->clients->create($request->safe()->except('open_portal'), $request->boolean('open_portal'));

        return redirect()->route('admin.clients.show', $client)->with('success', $request->boolean('open_portal')
            ? 'Client created and an invitation email was sent.' : 'Client created.');
    }

    public function show(Client $client)
    {
        $client->load(['users', 'projects' => fn ($q) => $q->latest(), 'invoices' => fn ($q) => $q->latest()->limit(10)]);

        return view('admin::clients.show', ['client' => $client, 'balance' => $client->outstandingBalance()]);
    }

    public function edit(Client $client)
    {
        return view('admin::clients.form', compact('client'));
    }

    public function update(ClientRequest $request, Client $client)
    {
        $this->clients->update($client, $request->safe()->except('open_portal'));

        return redirect()->route('admin.clients.show', $client)->with('success', 'Client updated.');
    }

    public function destroy(Client $client)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->clients->delete($client);

        return redirect()->route('admin.clients.index')->with('success', 'Client deleted.');
    }

    public function invite(Client $client, Request $request)
    {
        $data = $request->validate(['user_id' => ['required', 'exists:users,id']]);
        $user = $client->users()->findOrFail($data['user_id']);
        $this->clients->sendInvitation($user);

        return back()->with('success', "Invitation sent to {$user->email}.");
    }

    public function addUser(Client $client, Request $request)
    {
        $data = $request->validate(['name' => ['required', 'max:120'], 'email' => ['required', 'email'], 'phone' => ['nullable', 'max:40']]);
        $this->clients->openPortalAccess($client, $data['name'], $data['email'], $data['phone'] ?? null);

        return back()->with('success', 'Portal login created and invitation sent.');
    }

    public function toggleUser(Client $client, User $user)
    {
        abort_unless($user->client_id === $client->id, 404);
        $this->clients->toggleAccess($user);

        return back()->with('success', $user->is_active ? 'Access restored.' : 'Access disabled.');
    }
}
