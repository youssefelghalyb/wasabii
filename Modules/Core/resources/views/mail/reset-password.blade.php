<x-core::mail.layout preheader="Use the secure link to choose a new password." title="Reset password">
    <x-core::mail.heading eyebrow="Account security">Reset your password</x-core::mail.heading>
    <p style="margin:0 0 14px;">Hi {{ strtok($user->name, ' ') }}, we received a request to reset the password for <strong>{{ $user->email }}</strong>.</p>
    <x-core::mail.button :url="$url">Choose a new password</x-core::mail.button>
    <p style="margin:18px 0 0;font-size:13.5px;color:#6a6d64;">This link expires in {{ config('auth.passwords.users.expire', 60) }} minutes. If you did not ask for this, you can safely ignore this email — your password will not change.</p>
</x-core::mail.layout>
