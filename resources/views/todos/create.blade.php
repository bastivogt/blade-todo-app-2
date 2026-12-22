<x-layouts.base-layout title="Create Todo">
    <x-card title="Create Todo" class="mb-4">
        <form action="{{ route('todos.store') }}" method="POST" novalidate>
            @csrf
            <x-form-fields.todos.create />
            <button class="btn btn-primary" type="submit">Create Todo</button>
        </form>
    </x-card>
    <a class="link" href="{{ route('todos.index') }}">Back to Todos</a>
</x-layouts.base-layout>