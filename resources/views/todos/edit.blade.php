<x-layouts.base-layout title="Update Todo">
    <x-card title="Update Todo" class="mb-4">
        <form action="{{ route('todos.update', $todo) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            <x-form-fields.todos.update :todo="$todo" />
            <div class="mb-4 text-sm">
                <p><strong>Created At:</strong> {{ $todo->created_at }}</p>
                <p><strong>Updated At:</strong> {{ $todo->updated_at }}</p>
            </div>
            <button class="btn btn-primary" type="submit">Update Todo</button>
        </form>
    </x-card>
    <a class="link" href="{{ route('todos.index') }}">Back to Todos</a>

</x-layouts.base-layout>