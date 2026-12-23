<x-layouts.base-layout>
    <x-slot:title>
        {{ __('Login') }}
    </x-slot:title>
    <x-card title="{{ __('Login') }}" class="max-w-md mx-auto mb-4">
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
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
            <button class="btn btn-primary" type="submit">{{ __('Login') }}</button>
        </form>
    </x-card>
    <div class="w-full max-w-md mx-auto">
        <a href="{{ route('register') }}" class="link">{{ __("Don't have an account? Register") }}</a>
    </div>
</x-layouts.base-layout>