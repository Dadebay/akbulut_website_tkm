<x-laravel-ui-adminlte::adminlte-layout>
    <x-auth.partials.shell :title="__('auth.reset_password_message')">
        <form method="post" action="{{ route('password.update') }}">
            @csrf

            @php
                if (!isset($token)) {
                    $token = \Request::route('token');
                }
            @endphp

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="login-field @error('email') is-invalid @enderror">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('auth.email') }}"
                    class="form-control @error('email') is-invalid @enderror">
                <span class="fas fa-envelope field-icon"></span>
                @error('email')
                    <span class="error invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-field @error('password') is-invalid @enderror">
                <input type="password" name="password" placeholder="{{ __('auth.password') }}"
                    class="form-control @error('password') is-invalid @enderror">
                <span class="fas fa-lock field-icon"></span>
                @error('password')
                    <span class="error invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-field">
                <input type="password" name="password_confirmation" placeholder="{{ __('auth.password_confirmation') }}"
                    class="form-control">
                <span class="fas fa-lock field-icon"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-login">{{ __('auth.reset_password_button') }}</button>
        </form>

        <x-slot:links>
            <a href="{{ route('login') }}">{{ __('auth.back_to_login') }}</a>
        </x-slot:links>
    </x-auth.partials.shell>
</x-laravel-ui-adminlte::adminlte-layout>
