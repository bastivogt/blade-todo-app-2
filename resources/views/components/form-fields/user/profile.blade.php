@props([
    'user' => null,
])
<div class="mb-4">
    <label for="name">{{ __('Name') }}</label>
    <input class="input w-full @error('name') input-error @enderror" type="text" name="name" id="name" value="{{ $user->name ?? old('name') }}" required>
    @error('name')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>
<div class="mb-4">
    <label for="email">{{ __('Email') }}</label>
    <input class="input w-full @error('email') input-error @enderror" type="email" name="email" id="email" value="{{ $user->email ?? old('email') }}" required>
    @error('email')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>