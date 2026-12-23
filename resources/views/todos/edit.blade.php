<x-layouts.base-layout title="{{ __('Update Todo') }}">
    <x-card title="{{ __('Update Todo') }}" class="mb-4">
        <form action="{{ route('todos.update', $todo) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            <x-form-fields.todos.update :todo="$todo" />
            <div class="mb-4 text-sm">
                <p><strong>{{ __('Created At') }}:</strong> {{ $todo->created_at }}</p>
                <p><strong>{{ __('Updated At') }}:</strong> {{ $todo->updated_at }}</p>
            </div>
            <button class="btn btn-primary" type="submit">{{ __('Update Todo') }}</button>
        </form>
    </x-card>
    <a class="link" href="{{ route('todos.index') }}">{{ __('Back to Todos') }}</a>

</x-layouts.base-layout>