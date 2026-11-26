<x-laravel-ui-adminlte::adminlte-layout>
    <x-auth.partials.shell :title="__('auth.confirm_password_message')">
        <form method="post" action="{{ route('password.confirm') }}">
            @csrf

            <div class="login-field @error('password') is-invalid @enderror">
                <input type="password" name="password" placeholder="{{ __('auth.password') }}" required
                    autocomplete="current-password" class="form-control @error('password') is-invalid @enderror">
                <span class="fas fa-lock field-icon"></span>
                @error('password')
                    <span class="error invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-login">{{ __('auth.confirm_password_button') }}</button>
        </form>

        <x-slot:links>
            <a href="{{ route('password.request') }}">{{ __('auth.forgot_password') }}</a>
        </x-slot:links>
    </x-auth.partials.shell>
</x-laravel-ui-adminlte::adminlte-layout>
