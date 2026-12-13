
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SJM - {{ __('Add New Task') }}</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tasks.css') }}">
</head>

<body>
    <div class="layout">

        <aside class="sidebar">
            <div class="logo">SJM</div>

            <div class="subtitle">
                {{ __('Student Part-Time Job') }}<br>
                {{ __('Management System') }}
            </div>

            <nav class="nav">
                <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                <a href="{{ route('work-records.index') }}">{{ __('Work Records') }}</a>
                <a href="{{ route('monthly-reports.index') }}">{{ __('Monthly Reports') }}</a>
                <a href="{{ route('tasks.index') }}" class="active">{{ __('Task Management') }}</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">{{ __('Logout') }}</button>
                </form>
            </nav>
        </aside>

        <main class="main">

            <header class="topbar">
                <div>
                    <h1>{{ __('Add New Task') }}</h1>
                    <p class="muted">{{ __('Create and organize your tasks.') }}</p>
                </div>

                <div class="language-switch">
                    <a href="{{ route('language.switch', 'en') }}">English</a>
                    |
                    <a href="{{ route('language.switch', 'ja') }}">日本語</a>
                </div>
            </header>

            <section class="panel task-form-panel">

                <div class="task-form-heading">
                    <h2>{{ __('Task Information') }}</h2>
                    <p>{{ __('Enter the details of your new task below.') }}</p>
                </div>

                <form action="{{ route('tasks.store') }}" method="POST" class="task-form">
                    @csrf

                    <div class="task-form-group">
                        <label for="title">
                            {{ __('Task Title') }} <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="{{ __('e.g. Complete PHP assignment') }}"
                            required
                        >

                        @error('title')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="task-form-group">
                        <label for="description">{{ __('Description') }}</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="{{ __('Write a short description about your task...') }}"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="task-form-row">

                        <div class="task-form-group">
                            <label for="deadline">{{ __('Deadline') }}</label>

                            <input
                                type="date"
                                id="deadline"
                                name="deadline"
                                value="{{ old('deadline') }}"
                            >

                            @error('deadline')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="task-form-group">
                            <label for="status">{{ __('Status') }}</label>

                            <select id="status" name="status" required>
                                <option value="Pending" {{ old('status', 'Pending') === 'Pending' ? 'selected' : '' }}>
                                    {{ __('Pending') }}
                                </option>

                                <option value="Completed" {{ old('status') === 'Completed' ? 'selected' : '' }}>
                                    {{ __('Completed') }}
                                </option>
                            </select>

                            @error('status')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="task-form-actions">
                        <a href="{{ route('tasks.index') }}" class="task-cancel-btn">
                            {{ __('Cancel') }}
                        </a>

                        <button type="submit" class="task-save-btn">
                            {{ __('Save Task') }}
                        </button>
                    </div>

                </form>

            </section>

        </main>
    </div>
</body>

</html>
