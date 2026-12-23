<x-layouts.base-layout>
    <x-slot:title>
        {{ __('Change Password') }}
    </x-slot:title>
    <x-card class="mb-4">
        <x-slot:title>
            {{ __('Change Password') }}
        </x-slot:title>
        <form action="{{ route('user.profile.password.update') }}" method="post">
            @csrf
            @method('PUT')
            <x-form-fields.user.change-password />
            <button type="submit" class="btn btn-primary">{{ __('Change Password') }}</button>
        </form>
    </x-card>
    <a class="link" href="{{ route('user.profile') }}">{{ __('Back to Profile') }}</a>
</x-layouts.base-layout>