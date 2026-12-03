<?php

namespace Modules\Core\Services;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Modules\Core\Mail\WelcomeMail;

class TeamService extends Service
{
    public function create(array $data): User
    {
        $user = User::create($data + ['password' => Str::password(24)]);

        $token = Password::broker()->createToken($user);
        Mail::to($user->email)->send(new WelcomeMail($user, route('password.reset', ['token' => $token, 'email' => $user->email])));

        return $user;
    }

    public function update(User $user, array $data): User
    {
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return $user;
    }
}
