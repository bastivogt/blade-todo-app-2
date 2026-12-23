<x-layouts.base-layout>
    <x-slot:title>
        User Profile
    </x-slot:title>
    <x-card class="mb-4">
        <x-slot:title>
            User Profile
        </x-slot:title>
        <form action="{{ route('user.profile.update') }}" method="post">
            @csrf
            @method('PUT')
            <x-form-fields.user.profile :user="$user" />
            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </x-card>
    <a class="link" href="{{ route('user.profile.password') }}">Change Password</a>
</x-layouts.base-layout>