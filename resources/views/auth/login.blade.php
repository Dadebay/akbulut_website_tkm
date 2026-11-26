<x-laravel-ui-adminlte::adminlte-layout>
    <x-auth.partials.shell :title="__('auth.sign_in_message')">
        <form method="post" action="{{ url('/admin/login') }}">
            @csrf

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

            <div class="login-options">
                <div class="form-check">
                    <input type="checkbox" id="remember" name="remember" class="form-check-input">
                    <label for="remember" class="form-check-label">{{ __('auth.remember_me') }}</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-login">{{ __('auth.login_button') }}</button>
        </form>

        <x-slot:links>
            <a href="{{ route('password.request') }}">{{ __('auth.forgot_password') }}</a>
        </x-slot:links>
    </x-auth.partials.shell>
</x-laravel-ui-adminlte::adminlte-layout>
