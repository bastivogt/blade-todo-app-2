@props([
    'todo' => null,
    'showDescription' => false,
    'descriptionLimit' => 50,


])


<div {{ $attributes->class([
    'card bg-base-100 dark:bg-base-200 shadow-sm w-full card-md'
]) }}>

    <div class="card-body">
        <div class="card-title">
            <h3>{{ $todo->title }} <span class="badge {{ $todo->completed ? ' badge-success' : ' badge-error' }}">{{ $todo->completed ? __('Completed') : __('Not Completed') }}</span></h3>
        </div>
        @if($showDescription)
            <p class="mb-4">{{ $todo->shortDescription($descriptionLimit) }}</p>
        @endif
        

        <div class="justify-end card-actions">
            <a class="btn btn-secondary" href="{{ route('todos.show', $todo) }}">{{ __('View') }}</a>
            <a class="btn btn-primary" href="{{ route('todos.edit', $todo) }}">{{ __('Edit') }}</a>
            <form action="{{ route('todos.toggle-completed', $todo) }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <button class="btn {{ $todo->completed ? 'btn-secondary' : 'btn-success' }}" type="submit">{{ $todo->completed ? __('Not Completed') : __('Completed') }}</button>
            </form>
            <form action="{{ route('todos.destroy', $todo) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure you want to delete this todo?') }}');">
                @csrf
                @method('DELETE')
                <button class="btn btn-error" type="submit"
                >{{ __('Delete') }}</button>
            </form>
        </div>

    </div>
</div>