<x-core::layouts.auth title="Sign in">
    <p class="eyebrow">Welcome back</p>
    <h1 class="page-title mt-3">Sign in</h1>
    <p class="mt-3 text-muted">Clients and the Wassabii team sign in here.</p>

    @if(session('status'))<x-core::alert type="success" class="mt-6">{{ session('status') }}</x-core::alert>@endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <x-core::field name="email" label="Email">
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input @error('email') input-error @enderror">
        </x-core::field>
        <x-core::field name="password" label="Password">
            <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
        </x-core::field>
        <div class="flex items-center justify-between text-sm">
            <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" name="remember" class="check"> Remember me</label>
            <a href="{{ route('password.request') }}" class="link">Forgot password?</a>
        </div>
        <button class="btn btn-primary w-full py-3.5">Sign in <x-core::icon name="arrow-right" class="size-4" /></button>
    </form>
    <p class="mt-8 text-center text-sm text-muted">Not a client yet? <a href="{{ route('website.contact') }}" class="link">Start a project</a></p>
</x-core::layouts.auth>
