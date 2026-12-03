<x-core::mail.layout :preheader="'Your '.config('core.brand.name').' account is ready. Set your password to get started.'" title="Welcome">
    <x-core::mail.heading eyebrow="Welcome aboard">Hi {{ strtok($user->name, ' ') }}, your account is ready.</x-core::mail.heading>

    @if($user->isClient())
        <p style="margin:0 0 14px;">Thanks for choosing {{ config('core.brand.name') }}. We have opened your personal client dashboard so you can follow everything about your project in one place.</p>
        <x-core::mail.panel title="What you can do">
            <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                @foreach(['Follow the plan — phases, tasks and live progress', 'Request updates or changes and track our answer', 'See invoices, payments and balances at any time'] as $line)
                <tr><td style="width:22px;vertical-align:top;color:#4b5f35;font-weight:700;padding:3px 0;">✓</td><td style="padding:3px 0;">{{ $line }}</td></tr>
                @endforeach
            </table>
        </x-core::mail.panel>
    @else
        <p style="margin:0 0 14px;">You have been added to the {{ config('core.brand.name') }} team workspace as <strong>{{ $user->role->label() }}</strong>. Set a password to sign in to the admin dashboard.</p>
    @endif

    <x-core::mail.button :url="$url">Set your password</x-core::mail.button>
    <p style="margin:18px 0 0;font-size:13.5px;color:#6a6d64;">Your sign-in email is <strong style="color:#1f221c;">{{ $user->email }}</strong>. This link expires in {{ config('auth.passwords.users.expire', 60) }} minutes — if it has expired you can request a new one from the sign-in page.</p>
</x-core::mail.layout>
