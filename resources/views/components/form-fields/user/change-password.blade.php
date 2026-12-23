<div class="mb-4">
    <label for="current_password">{{ __('Current Password') }}</label>
    <input class="input w-full @error('current_password') input-error @enderror" type="password" name="current_password" id="current_password" required>
    @error('current_password')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>
<div class="mb-4">
    <label for="new_password">{{ __('New Password') }}</label>
    <input class="input w-full @error('new_password') input-error @enderror" type="password" name="new_password" id="new_password" required>
    @error('new_password')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>
<div class="mb-4">
    <label for="new_password_confirmation">{{ __('Confirm New Password') }}</label>
    <input class="input w-full @error('new_password_confirmation') input-error @enderror" type="password" name="new_password_confirmation" id="new_password_confirmation" required>
    @error('new_password_confirmation')
        <span class="text-error text-sm">{{ $message }}</span>
    @enderror
</div>