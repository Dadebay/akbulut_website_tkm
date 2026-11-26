<x-laravel-ui-adminlte::adminlte-layout>
    <x-auth.partials.shell :title="__('auth.register_message')">
        <form method="post" action="{{ route('register') }}">
            @csrf

            <div class="login-field @error('name') is-invalid @enderror">
                <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('auth.name') }}"
                    class="form-control @error('name') is-invalid @enderror">
                <span class="fas fa-user field-icon"></span>
                @error('name')
                    <span class="error invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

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

            <button type="submit" class="btn btn-primary btn-login">{{ __('auth.register_button') }}</button>
        </form>

        <x-slot:links>
            <a href="{{ route('login') }}">{{ __('auth.have_account') }}</a>
        </x-slot:links>
    </x-auth.partials.shell>
</x-laravel-ui-adminlte::adminlte-layout>
