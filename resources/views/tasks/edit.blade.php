
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SJM - {{ __('Edit Task') }}</title>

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
                    <h1>{{ __('Edit Task') }}</h1>
                    <p class="muted">{{ __('Update your task information.') }}</p>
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
                    <p>{{ __('Make changes to your existing task below.') }}</p>
                </div>

                <form
                    action="{{ route('tasks.update', $task->id) }}"
                    method="POST"
                    class="task-form"
                >
                    @csrf
                    @method('PUT')

                    <div class="task-form-group">
                        <label for="title">
                            {{ __('Task Title') }} <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $task->title) }}"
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
                        >{{ old('description', $task->description) }}</textarea>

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
                                value="{{ old('deadline', $task->deadline?->format('Y-m-d')) }}"
                            >

                            @error('deadline')
                                <p class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="task-form-group">
                            <label for="status">{{ __('Status') }}</label>

                            <select id="status" name="status" required>
                                <option value="Pending" {{ old('status', $task->status) === 'Pending' ? 'selected' : '' }}>
                                    {{ __('Pending') }}
                                </option>

                                <option value="Completed" {{ old('status', $task->status) === 'Completed' ? 'selected' : '' }}>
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
                            {{ __('Update Task') }}
                        </button>
                    </div>

                </form>

            </section>

        </main>
    </div>
</body>

</html>
