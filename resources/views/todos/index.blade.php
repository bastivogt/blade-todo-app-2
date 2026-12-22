<x-layouts.base-layout>
    <x-slot:title>
        Todos
    </x-slot:title>
    
    
    <a class="btn btn-primary btn-xl mb-16" href="{{ route('todos.create') }}">Create New Todo</a>
    
    <h1>Todos</h1>
    @if($todos->isEmpty())
        <p>No todos found.</p>
    @else
        <ul>
            @foreach($todos as $todo)
                <x-todos.todo-item :todo="$todo" :show-description="true" :description-limit="300" class="mb-4" />
            @endforeach
        </ul>
    @endif
</x-layouts.base-layout>