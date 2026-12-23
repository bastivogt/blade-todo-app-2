<x-layouts.base-layout title="{{ __('Create Todo') }}">
    <x-card title="{{ __('Create Todo') }}" class="mb-4">
        <form action="{{ route('todos.store') }}" method="POST" novalidate>
            @csrf
            <x-form-fields.todos.create />
            <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
        </form>
    </x-card>
    <a class="link" href="{{ route('todos.index') }}">{{ __('Back to Todos') }}</a>
</x-layouts.base-layout>