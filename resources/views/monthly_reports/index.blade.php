
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Monthly Reports') }} - SJM</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/work-records.css') }}">
    <link rel="stylesheet" href="{{ asset('css/monthly-reports.css') }}">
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

                <a href="{{ route('work-records.index') }}">{{ __('Work Records') }}</a>

                <a href="{{ route('monthly-reports.index') }}" class="active">
                    {{ __('Monthly Reports') }}
                </a>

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
                    <h1>{{ __('Monthly Reports') }}</h1>
                    <p>{{ __('Review your monthly working hours and earnings.') }}</p>
                </div>

                <div class="language-switcher">
                    <a href="{{ route('language.switch', 'ja') }}"
                        class="{{ app()->getLocale() === 'ja' ? 'active' : '' }}">日本語</a>
                    <span>|</span>
                    <a href="{{ route('language.switch', 'en') }}"
                        class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">English</a>
                </div>
            </header>

            <!-- Month Filter -->
            <section class="records-section">

                <h2>{{ __('Select Report Month') }}</h2>

                <form action="{{ route('monthly-reports.index') }}" method="GET" class="month-filter">

                    <label for="month">{{ __('Select Month:') }}</label>

                    <input type="month" id="month" name="month"
                        value="{{ $selectedMonth }}" required>

                    <button type="submit" class="button">{{ __('Filter') }}</button>

                    <a href="{{ route('monthly-reports.index', ['month' => now()->format('Y-m')]) }}"
                        class="button">
                        {{ __('Current Month') }}
                    </a>

                </form>

                <p class="muted">
                    {{ __('Report for') }}
                    {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}
                </p>

            </section>

            <!-- Monthly Summary -->
            <section class="report-cards">

                <div class="report-card">
                    <p>{{ __('Total Working Hours') }}</p>
                    <h2>{{ number_format($totalHours, 1) }} {{ __('hours') }}</h2>
                </div>

                <div class="report-card">
                    <p>{{ __('Total Monthly Salary') }}</p>
                    <h2>¥{{ number_format($totalSalary) }}</h2>
                </div>

                <div class="report-card">
                    <p>{{ __('Total Work Records') }}</p>
                    <h2>{{ $totalRecords }} {{ __('records') }}</h2>
                </div>

            </section>

            <!-- Work Record Details -->
            <section class="records-section">

                <h2>{{ __('Work Record Details') }}</h2>

                <div class="table-container">

                    <table>
                        <thead>
                            <tr>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Start Time') }}</th>
                                <th>{{ __('End Time') }}</th>
                                <th>{{ __('Working Hours') }}</th>
                                <th>{{ __('Hourly Wage') }}</th>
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
                                    <td>{{ $record->work_date->format('Y-m-d') }}</td>
                                    <td>{{ $start->format('H:i') }}</td>
                                    <td>{{ $end->format('H:i') }}</td>
                                    <td>{{ number_format($hours, 1) }} {{ __('hours') }}</td>
                                    <td>¥{{ number_format($record->hourly_wage) }}</td>
                                    <td>¥{{ number_format($salary) }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6">
                                        {{ __('No work records found for this month.') }}
                                    </td>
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
