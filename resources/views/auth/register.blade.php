<x-layouts.base-layout>
    <x-slot:title>
        {{ __('Register') }}
    </x-slot:title>
    <x-card title="{{ __('Register') }}" class="max-w-md mx-auto mb-4">
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <div class="mb-4">
                <label for="name">{{ __('Name') }}</label>
                <input class="input w-full @error('name') border-red-500 @enderror" type="text" name="name" id="name" required value="{{ old('name', '') }}">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="email">{{ __('Email') }}</label>
                <input class="input w-full @error('email') border-red-500 @enderror" type="email" name="email" id="email" required value="{{ old('email', '') }}">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="password">{{ __('Password') }}</label>
                <input class="input w-full @error('password') border-red-500 @enderror" type="password" name="password" id="password" required>
                @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                <input class="input w-full @error('password_confirmation') border-red-500 @enderror" type="password" name="password_confirmation" id="password_confirmation" required>
                @error('password_confirmation')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <button class="btn btn-primary" type="submit">{{ __('Register') }}</button>
        </form>
    </x-card>
    <div class="w-full max-w-md mx-auto">
        <a href="{{ route('login.form') }}" class="link">{{ __('Already have an account? Login') }}</a>
    </div>
</x-layouts.base-layout>