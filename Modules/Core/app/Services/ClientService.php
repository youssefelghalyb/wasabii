<?php

namespace Modules\Core\Services;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Modules\Core\Enums\ClientStatus;
use Modules\Core\Enums\UserRole;
use Modules\Core\Mail\WelcomeMail;
use Modules\Core\Models\Client;

class ClientService extends Service
{
    /**
     * Create a client company and, optionally, its first portal login. The login
     * receives a "set your password" email so no password is ever shared in plain text.
     */
    public function create(array $data, bool $openPortal = true): Client
    {
        $client = $this->transaction(function () use ($data) {
            $client = Client::create($data);
            $client->logActivity("Client {$client->company} was added");

            return $client;
        });

        if ($openPortal) {
            $this->openPortalAccess($client, $data['contact_name'], $data['email'], $data['phone'] ?? null);
        }

        return $client;
    }

    public function update(Client $client, array $data): Client
    {
        $client->update($data);
        $client->logActivity('Client details updated');

        return $client;
    }

    public function archive(Client $client): void
    {
        $client->update(['status' => ClientStatus::Archived]);
        $client->users()->update(['is_active' => false]);
    }

    public function delete(Client $client): void
    {
        $this->transaction(function () use ($client) {
            $client->users()->delete();
            $client->delete();
        });
    }

    /** Create a portal login for the client and email the invitation. */
    public function openPortalAccess(Client $client, string $name, string $email, ?string $phone = null): User
    {
        $user = User::firstOrNew(['email' => $email]);

        abort_if($user->exists && $user->client_id !== $client->id, 422, 'That email already belongs to another account.');

        $user->fill([
            'name' => $name,
            'phone' => $phone,
            'role' => UserRole::Client,
            'client_id' => $client->id,
            'is_active' => true,
        ]);

        if (! $user->exists) {
            $user->password = Str::password(24);
        }

        $user->save();
        $this->sendInvitation($user);
        $client->logActivity("Portal access opened for {$user->email}");

        return $user;
    }

    public function sendInvitation(User $user): void
    {
        $token = Password::broker()->createToken($user);
        $url = route('password.reset', ['token' => $token, 'email' => $user->email]);

        Mail::to($user->email)->send(new WelcomeMail($user, $url));
    }

    public function toggleAccess(User $user): User
    {
        $user->update(['is_active' => ! $user->is_active]);

        return $user;
    }
}
