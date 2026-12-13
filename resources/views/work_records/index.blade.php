
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Work Records') }} - SJM</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/work-records.css') }}">
</head>

<body>

    <div class="layout">

        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>SJM</h2>
                <p>{{ __('Student Part-Time Job') }} {{ __('Management System') }}</p>
            </div>

            <nav class="nav">
                <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                <a href="{{ route('work-records.index') }}" class="active">{{ __('Work Records') }}</a>
                <a href="{{ route('monthly-reports.index') }}">{{ __('Monthly Reports') }}</a>
                <a href="{{ route('tasks.index') }}">{{ __('Task Management') }}</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">{{ __('Logout') }}</button>
                </form>
            </nav>
        </aside>

        <main class="main">
            <header class="page-header">
                <div>
                    <h1>{{ __('Work Records') }}</h1>
                    <p>{{ __('View and manage your part-time work hours and earnings.') }}</p>
                </div>

                <div class="language-switcher">
                    <a href="{{ route('language.switch', 'ja') }}"
                        class="{{ app()->getLocale() === 'ja' ? 'active' : '' }}">日本語</a>
                    <span>|</span>
                    <a href="{{ route('language.switch', 'en') }}"
                        class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">English</a>
                </div>
            </header>

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-message">
                    {{ __('Please check your input and try again.') }}
                </div>
            @endif

            <section class="records-section">
                <h2>{{ __('Work Records by Month') }}</h2>

                <form action="{{ route('work-records.index') }}" method="GET" class="month-filter">
                    <label for="month">{{ __('Select Month:') }}</label>

                    <input type="month" id="month" name="month"
                        value="{{ $selectedMonth }}" required>

                    <button type="submit" class="button">{{ __('Filter') }}</button>

                    <a href="{{ route('work-records.index', ['month' => now()->format('Y-m')]) }}"
                        class="button">
                        {{ __('Current Month') }}
                    </a>
                </form>

                <p class="muted">
                    {{ __('Showing records for') }}
                    {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}
                </p>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ __('Actions') }}</th>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Start Time') }}</th>
                                <th>{{ __('End Time') }}</th>
                                <th>{{ __('Working Hours') }}</th>
                                <th>{{ __('Salary') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($records as $record)
                                @php
                                    $start = \Carbon\Carbon::parse($record->start_time);
                                    $end = \Carbon\Carbon::parse($record->end_time);
                                    $hours = $start->diffInMinutes($end) / 60;
                                    $salary = $hours * $record->hourly_wage;
                                @endphp

                                <tr>
                                    <td>
                                        <a href="{{ route('work-records.edit', $record) }}"
                                            class="action-link edit-button">
                                            {{ __('Edit') }}
                                        </a>

                                        <form action="{{ route('work-records.destroy', $record) }}"
                                            method="POST"
                                            onsubmit="return confirm('{{ __('Are you sure you want to delete this work record?') }}');"
                                            style="display: inline;">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-link delete-button">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </td>

                                    <td>{{ $record->work_date->format('Y-m-d') }}</td>
                                    <td>{{ $start->format('H:i') }}</td>
                                    <td>{{ $end->format('H:i') }}</td>
                                    <td>{{ number_format($hours, 1) }} {{ __('hours') }}</td>
                                    <td>¥{{ number_format($salary) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">{{ __('No work records found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>

        </main>
    </div>

</body>

</html>
