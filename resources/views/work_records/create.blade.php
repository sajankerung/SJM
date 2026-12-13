
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Add Work Record') }} - SJM</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/work-records.css') }}">
</head>

<body>
    <main class="main">

        <header class="topbar">
            <div>
                <h1>{{ __('Add Work Record') }}</h1>
                <p class="muted">{{ __('Enter your part-time work details.') }}</p>
            </div>

            <div class="topbar-actions">
                <div class="language-switcher">
                    <a href="{{ route('language.switch', 'ja') }}"
                        class="{{ app()->getLocale() === 'ja' ? 'active' : '' }}">日本語</a>
                    <span>|</span>
                    <a href="{{ route('language.switch', 'en') }}"
                        class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">English</a>
                </div>

                <a href="{{ route('dashboard') }}" class="button">
                    {{ __('Back to Dashboard') }}
                </a>
            </div>
        </header>

        @if ($errors->any())
            <div class="form-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('work-records.store') }}" method="POST" class="work-form">
            @csrf

            <label for="work_date">{{ __('Work Date') }}</label>
            <input type="date" id="work_date" name="work_date"
                value="{{ old('work_date') }}" required>

            <div class="form-row">
                <div>
                    <label for="start_time">{{ __('Start Time') }}</label>
                    <input type="time" id="start_time" name="start_time"
                        value="{{ old('start_time') }}" required>
                </div>

                <div>
                    <label for="end_time">{{ __('End Time') }}</label>
                    <input type="time" id="end_time" name="end_time"
                        value="{{ old('end_time') }}" required>
                </div>
            </div>

            <label for="hourly_wage">{{ __('Hourly Wage (¥)') }}</label>
            <input type="number" id="hourly_wage" name="hourly_wage"
                min="1" max="999999" step="1"
                value="{{ old('hourly_wage', 1200) }}" required>

            <button type="submit" class="button">
                {{ __('Save Work Record') }}
            </button>
        </form>
    </main>
</body>

</html>
