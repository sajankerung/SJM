<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SJM - Student Part-Time Job Management</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="logo">SJM</div>
            <div class="subtitle">Student Part-Time Job<br>Management System</div>

            <nav class="nav">
                <a href="/" class="active">{{ __('Dashboard') }}</a>
                <a href="{{ route('work-records.index') }}">{{ __('Work Records') }}</a>
                <a href="{{ route('monthly-reports.index') }}">{{ __('Monthly Reports') }}</a>
                <a href="{{ route('tasks.index') }}">{{ __('Task Management') }}</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">{{ __('Logout') }}</button>
                </form>
            </nav>
        </aside>

        <main class="main">
            <header class="topbar">
                <div>
                    <h1>{{ __('Dashboard') }}</h1>
                    <p class="muted">{{ __('Manage your work hours and earnings.') }}</p>
                </div>

                <div class="topbar-actions">
                    <div class="language-switcher">
                        <a href="{{ route('language.switch', 'ja') }}"
                            class="{{ app()->getLocale() === 'ja' ? 'active' : '' }}">
                            日本語
                        </a>

                        <span>|</span>

                        <a href="{{ route('language.switch', 'en') }}"
                            class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">
                            English
                        </a>
                    </div>

                    <a href="{{ route('work-records.create') }}" class="button">+ {{ __('Add Work Record') }}</a>
                </div>
            </header>

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <section class="cards">
                <div class="card">
                    <p>{{ __('Working Hours This Month') }}</p>
                    <div class="amount">{{ number_format($totalHours, 1) }} {{ __('hours') }}</div>
                </div>

                <div class="card">
                    <p>{{ __('Estimated Salary This Month') }}</p>
                    <div class="amount">¥{{ number_format($totalSalary) }}</div>
                </div>

                <div class="card">
                    <p>{{ __('Work Records This Month') }}</p>
                    <div class="amount">{{ $totalRecords }} {{ __('records') }}</div>
                </div>
            </section>

            <section class="panel">
                <h2>{{ __('Recent Work Records') }}</h2>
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
                        @forelse ($recentRecords as $record)
                            @php
                                $start = \Carbon\Carbon::parse($record->start_time);
                                $end = \Carbon\Carbon::parse($record->end_time);
                                $hours = $start->diffInMinutes($end) / 60;
                                $salary = $hours * $record->hourly_wage;
                            @endphp

                            <tr>
                                <td>
                                    <a href="{{ route('work-records.edit', $record) }}"
                                        class="action-link edit-button">{{ __('Edit') }}</a>
                                </td>
                                <td>{{ $record->work_date->format('Y-m-d') }}</td>
                                <td>{{ $start->format('H:i') }}</td>
                                <td>{{ $end->format('H:i') }}</td>
                                <td>{{ number_format($hours, 1) }} hours</td>
                                <td>¥{{ number_format($salary) }}</td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    {{ __('No work records yet. Add your first work record to get started.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>

</html>
