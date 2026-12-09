<section>
    <header>
        <h2 class="card-title">{{ __('Update Password') }}</h2>
        <p class="mt-1 text-sm text-base-content/70">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <fieldset class="fieldset">
            <legend class="fieldset-legend">@lang('Current Password')</legend>
            <input name="current_password" type="password" autocomplete="current-password"
                class="input w-full @error('current_password', 'updatePassword') input-error @enderror" />
            @error('current_password', 'updatePassword')
                <p class="label text-error">{{ $message }}</p>
            @enderror
        </fieldset>

        <fieldset class="fieldset">
            <legend class="fieldset-legend">@lang('New Password')</legend>
            <input name="password" type="password" autocomplete="new-password"
                class="input w-full @error('password', 'updatePassword') input-error @enderror" />
            @error('password', 'updatePassword')
                <p class="label text-error">{{ $message }}</p>
            @enderror
        </fieldset>

        <fieldset class="fieldset">
            <legend class="fieldset-legend">@lang('Confirm Password')</legend>
            <input name="password_confirmation" type="password" autocomplete="new-password"
                class="input w-full @error('password_confirmation', 'updatePassword') input-error @enderror" />
            @error('password_confirmation', 'updatePassword')
                <p class="label text-error">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="flex items-center gap-4 mt-4">
            <button class="btn btn-primary">{{ __('Save') }}</button>

            @if (session('status') === 'password-updated')
                <span class="text-sm text-success">{{ __('Saved.') }}</span>
            @endif
        </div>
    </form>
</section>
