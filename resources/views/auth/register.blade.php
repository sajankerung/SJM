
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Register') }} | SJM</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>

    <div class="auth-container">

        <div class="language-switch">
            <a href="{{ route('language.switch', 'en') }}">English</a>
            |
            <a href="{{ route('language.switch', 'ja') }}">日本語</a>
        </div>

        <h1>SJM</h1>
        <h2>{{ __('Create Your Account') }}</h2>
        <p>{{ __('Student Part-Time Job Management System') }}</p>

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">{{ __('Full Name') }}</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="{{ __('Enter your name') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">{{ __('Email Address') }}</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="{{ __('Enter your email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">{{ __('Password') }}</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="{{ __('At least 8 characters') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">{{ __('Confirm Password') }}</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="{{ __('Enter your password again') }}"
                    required
                >
            </div>

            <button type="submit">{{ __('Create Account') }}</button>
        </form>

        <p class="auth-link">
            {{ __('Already have an account?') }}
            <a href="{{ route('login') }}">{{ __('Login') }}</a>
        </p>

    </div>

</body>
</html>
