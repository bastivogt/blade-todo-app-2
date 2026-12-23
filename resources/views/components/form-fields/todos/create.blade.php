<div class="mb-4">
    <label for="title">{{ __('Title') }}</label>
    <input class="input w-full @error('title') input-error @enderror" type="text" name="title" id="title" value="{{ old('title') }}" required>
    @error('title')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>
<div class="mb-4">
    <label for="description">{{ __('Description') }}</label>
    <textarea class="textarea w-full @error('description') input-error @enderror" name="description" rows="12" id="description">{{ old('description') }}</textarea>
    @error('description')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>