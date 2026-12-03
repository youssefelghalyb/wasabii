<x-core::layouts.auth title="Set your password">
    <p class="eyebrow">Secure your account</p>
    <h1 class="page-title mt-3">Choose a password</h1>
    <p class="mt-3 text-muted">At least 8 characters, with letters and numbers.</p>
    <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-core::field name="email" label="Email">
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="input @error('email') input-error @enderror">
        </x-core::field>
        <x-core::field name="password" label="New password">
            <input id="password" name="password" type="password" required autocomplete="new-password" class="input @error('password') input-error @enderror">
        </x-core::field>
        <x-core::field name="password_confirmation" label="Confirm password">
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input">
        </x-core::field>
        <button class="btn btn-primary w-full py-3.5">Save password</button>
    </form>
</x-core::layouts.auth>
