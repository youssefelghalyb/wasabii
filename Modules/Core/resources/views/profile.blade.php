<x-core::layouts.dashboard title="Profile" :area="$layout">
    <x-core::page-header title="Your profile" eyebrow="Account" />
    <div class="grid gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('account.profile.update') }}" class="card card-pad space-y-5">
            @csrf @method('PUT')
            <h2 class="card-title">Details</h2>
            <x-core::field name="name" label="Full name"><input id="name" name="name" value="{{ old('name', $user->name) }}" required class="input"></x-core::field>
            <x-core::field name="email" label="Email"><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input"></x-core::field>
            <x-core::field name="phone" label="Phone"><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="input"></x-core::field>
            <button class="btn btn-primary">Save changes</button>
        </form>
        <form method="POST" action="{{ route('account.password.change') }}" class="card card-pad space-y-5">
            @csrf @method('PUT')
            <h2 class="card-title">Password</h2>
            <x-core::field name="current_password" label="Current password"><input id="current_password" name="current_password" type="password" required class="input"></x-core::field>
            <x-core::field name="password" label="New password" hint="At least 8 characters, with letters and numbers."><input id="password" name="password" type="password" required class="input"></x-core::field>
            <x-core::field name="password_confirmation" label="Confirm new password"><input id="password_confirmation" name="password_confirmation" type="password" required class="input"></x-core::field>
            <button class="btn btn-primary">Update password</button>
        </form>
    </div>
</x-core::layouts.dashboard>
