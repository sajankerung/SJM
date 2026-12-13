
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Task Management') }} - SJM</title>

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

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <header class="topbar">
                <div>
                    <h1>{{ __('Task Management') }}</h1>
                    <p class="muted">
                        {{ __('Manage your assignments, study plans, and daily tasks.') }}
                    </p>
                </div>

                <div class="topbar-actions">
                    <div class="language-switcher">
                        <a href="{{ route('language.switch', 'ja') }}"
                            class="{{ app()->getLocale() === 'ja' ? 'active' : '' }}">日本語</a>
                        <span>|</span>
                        <a href="{{ route('language.switch', 'en') }}"
                            class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">English</a>
                    </div>

                    <a href="{{ route('tasks.create') }}" class="button">
                        + {{ __('Add Task') }}
                    </a>
                </div>
            </header>

            <!-- Summary Cards -->
            <section class="cards">

                <div class="card">
                    <p>{{ __('Total Tasks') }}</p>
                    <div class="amount">{{ $totalTasks }}</div>
                </div>

                <div class="card">
                    <p>{{ __('Pending Tasks') }}</p>
                    <div class="amount">{{ $pendingTasks }}</div>
                </div>

                <div class="card">
                    <p>{{ __('Completed Tasks') }}</p>
                    <div class="amount">{{ $completedTasks }}</div>
                </div>

                <div class="card">
                    <p>{{ __('Overdue Tasks') }}</p>
                    <div class="amount overdue-amount">{{ $overdueTasks }}</div>
                </div>

            </section>

            <!-- Upcoming Task Reminder -->
            @if ($tomorrowTasks > 0)
                <div class="task-reminder">

                    <div class="reminder-icon">⚠</div>

                    <div class="reminder-content">
                        <h3>{{ __('Upcoming Task Reminder') }}</h3>

                        <p>
                            {{ __('You have') }} {{ $tomorrowTasks }}
                            {{ __('unfinished tasks due tomorrow.') }}
                            {{ __('Please complete them before the deadline.') }}
                        </p>
                    </div>

                </div>
            @endif

            <!-- Task List -->
            <section class="panel task-list-panel">

                <div class="task-list-heading">
                    <div>
                        <h2>{{ __('My Tasks') }}</h2>
                        <p>{{ __('Keep track of your assignments and daily activities.') }}</p>
                    </div>

                    <span class="task-count">
                        {{ $totalTasks }} {{ __('Tasks') }}
                    </span>
                </div>

                <!-- Task Filters -->
                <div class="task-filters">

                    <a href="{{ route('tasks.index', ['status' => 'All', 'sort' => $sort]) }}"
                        class="task-filter-btn {{ $filter === 'All' ? 'active' : '' }}">
                        {{ __('All') }}
                        <span>{{ $totalTasks }}</span>
                    </a>

                    <a href="{{ route('tasks.index', ['status' => 'Pending', 'sort' => $sort]) }}"
                        class="task-filter-btn {{ $filter === 'Pending' ? 'active' : '' }}">
                        {{ __('Pending') }}
                        <span>{{ $pendingTasks }}</span>
                    </a>

                    <a href="{{ route('tasks.index', ['status' => 'Completed', 'sort' => $sort]) }}"
                        class="task-filter-btn {{ $filter === 'Completed' ? 'active' : '' }}">
                        {{ __('Completed') }}
                        <span>{{ $completedTasks }}</span>
                    </a>

                </div>

                <!-- Task Sorting -->
                <div class="task-sorting">

                    <label for="sort">{{ __('Sort by:') }}</label>

                    <form action="{{ route('tasks.index') }}" method="GET">

                        <input type="hidden" name="status" value="{{ $filter }}">

                        <select name="sort" id="sort" onchange="this.form.submit()">

                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>
                                {{ __('Newest First') }}
                            </option>

                            <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>
                                {{ __('Oldest First') }}
                            </option>

                            <option value="deadline_asc" {{ $sort === 'deadline_asc' ? 'selected' : '' }}>
                                {{ __('Deadline: Earliest First') }}
                            </option>

                            <option value="deadline_desc" {{ $sort === 'deadline_desc' ? 'selected' : '' }}>
                                {{ __('Deadline: Latest First') }}
                            </option>

                        </select>

                    </form>

                </div>

                <!-- Task Search -->
                <div class="task-search">

                    <form action="{{ route('tasks.index') }}" method="GET">

                        <input type="hidden" name="status" value="{{ $filter }}">
                        <input type="hidden" name="sort" value="{{ $sort }}">

                        <input type="text" name="search" value="{{ $search }}"
                            placeholder="{{ __('Search tasks by title or description...') }}">

                        <button type="submit" class="search-button">
                            {{ __('Search') }}
                        </button>

                        @if ($search !== '')
                            <a href="{{ route('tasks.index', ['status' => $filter, 'sort' => $sort]) }}"
                                class="clear-search-button">
                                {{ __('Clear') }}
                            </a>
                        @endif

                    </form>

                </div>

                <!-- Task Table -->
                <div class="task-table-wrapper">
                    <table class="task-table">

                        <thead>
                            <tr>
                                <th>{{ __('Task Details') }}</th>
                                <th>{{ __('Deadline') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($tasks as $task)
                                <tr>

                                    <td class="task-details">
                                        <strong>{{ $task->title }}</strong>

                                        @if ($task->description)
                                            <p>{{ $task->description }}</p>
                                        @endif
                                    </td>

                                    <td class="task-deadline">

                                        @if ($task->deadline)

                                            @if ($task->status === 'Pending' && $task->deadline->isBefore(today()))
                                                <span class="task-overdue">
                                                    {{ $task->deadline->format('Y-m-d') }}
                                                    ({{ __('Overdue') }})
                                                </span>

                                            @elseif ($task->status === 'Pending' && $task->deadline->isToday())
                                                <span class="task-due-today">
                                                    {{ $task->deadline->format('Y-m-d') }}
                                                    ({{ __('Due Today') }})
                                                </span>

                                            @elseif ($task->status === 'Pending' && $task->deadline->isTomorrow())
                                                <span class="task-due-tomorrow">
                                                    {{ $task->deadline->format('Y-m-d') }}
                                                    ({{ __('Due Tomorrow') }})
                                                </span>

                                            @else
                                                {{ $task->deadline->format('Y-m-d') }}
                                            @endif

                                        @else
                                            {{ __('No deadline') }}
                                        @endif

                                    </td>

                                    <td>
                                        <span class="task-status {{ $task->status === 'Completed' ? 'status-completed' : 'status-pending' }}">
                                            {{ __($task->status) }}
                                        </span>
                                    </td>

                                    <td class="task-actions">

                                        <a href="{{ route('tasks.edit', $task->id) }}"
                                            class="action-link edit-button">
                                            {{ __('Edit') }}
                                        </a>

                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                            onsubmit="return confirm('{{ __('Are you sure you want to delete this task?') }}');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-link delete-button">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>

                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="task-empty">
                                        <div class="empty-task-content">
                                            <h3>{{ __('No tasks yet') }}</h3>
                                            <p>{{ __('Start organizing your work by creating your first task.') }}</p>

                                            <a href="{{ route('tasks.create') }}" class="button">
                                                + {{ __('Create Your First Task') }}
                                            </a>
                                        </div>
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
