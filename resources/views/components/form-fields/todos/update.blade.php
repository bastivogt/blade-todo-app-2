@props(['todo' => null])
<div class="mb-4">
    <label for="title">{{ __('Title') }}</label>
    <input class="input w-full" type="text" name="title" id="title" value="{{ old('title', $todo->title ?? '') }}" required>
    @error('title')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>
<div class="mb-4">
    <label for="description">{{ __('Description') }}</label>
    <textarea class="textarea w-full @error('description') input-error @enderror" name="description" rows="12" id="description">{{ old('description', $todo->description ?? '') }}</textarea>
    @error('description')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>
<div class="mb-4">
    <input type="hidden" name="completed" value="0">
    <input type="checkbox" class="checkbox" name="completed" id="completed" value="1" {{ old('completed', $todo->completed ?? false) ? 'checked' : '' }} />
    <label for="completed">{{ __('Completed') }}</label>
</div>