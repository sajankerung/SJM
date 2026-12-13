
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Login') }} | SJM</title>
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
        <h2>{{ __('Welcome Back') }}</h2>
        <p>{{ __('Student Part-Time Job Management System') }}</p>

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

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
                    placeholder="{{ __('Enter your password') }}"
                    required
                >
            </div>

            <button type="submit">{{ __('Login') }}</button>
        </form>

        <p class="auth-link">
            {{ __("Don't have an account?") }}
            <a href="{{ route('register') }}">{{ __('Create Account') }}</a>
        </p>
    </div>

</body>
</html>
