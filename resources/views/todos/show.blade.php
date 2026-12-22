<x-layouts.base-layout title="Todo Details">
    <x-todos.todo-single :todo="$todo" class="mb-4" />
    <a class="link" href="{{ route('todos.index') }}">Back to Todos</a>
</x-layouts.base-layout>