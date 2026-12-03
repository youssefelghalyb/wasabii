<x-core::layouts.auth title="Forgot password">
    <p class="eyebrow">Account recovery</p>
    <h1 class="page-title mt-3">Forgot your password?</h1>
    <p class="mt-3 text-muted">Enter your email and we will send you a secure link to choose a new one.</p>
    @if(session('status'))<x-core::alert type="success" class="mt-6">{{ session('status') }}</x-core::alert>@endif
    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <x-core::field name="email" label="Email">
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input @error('email') input-error @enderror">
        </x-core::field>
        <button class="btn btn-primary w-full py-3.5">Email me a reset link</button>
    </form>
    <p class="mt-8 text-center text-sm"><a href="{{ route('login') }}" class="link">Back to sign in</a></p>
</x-core::layouts.auth>
