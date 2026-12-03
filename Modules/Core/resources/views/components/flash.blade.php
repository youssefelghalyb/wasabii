@if(session('success'))<x-core::alert type="success" class="mb-6">{{ session('success') }}</x-core::alert>@endif
@if(session('error'))<x-core::alert type="error" class="mb-6">{{ session('error') }}</x-core::alert>@endif
@if($errors->any() && ! $errors->hasAny(['email', 'password']) )<x-core::alert type="error" class="mb-6">Please fix the highlighted fields and try again.</x-core::alert>@endif
