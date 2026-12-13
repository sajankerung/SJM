
<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkRecordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MonthlyReportController;
use App\Http\Controllers\TaskController;
use App\Models\Task;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

// Guest routes: only users who are not logged in
Route::middleware('guest')->group(function () {

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});


    // Language switching (available to guests and logged-in users)
    Route::get('/language/{locale}', function ($locale) {
        if (!in_array($locale, ['en', 'ja'])) {
            abort(404);
        }

        Session::put('locale', $locale);

        $previousUrl = url()->previous();

        if (str_contains($previousUrl, '/language/')) {
            return redirect()->route('login');
        }

        return redirect()->to($previousUrl);
    })->name('language.switch');


// Protected routes: login is required
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Work Records
    Route::get('/work-records/create', [WorkRecordController::class, 'create'])
        ->name('work-records.create');

    Route::post('/work-records', [WorkRecordController::class, 'store'])
        ->name('work-records.store');

    Route::get('/work-records', [WorkRecordController::class, 'index'])
        ->name('work-records.index');

    Route::get('/work-records/{workRecord}/edit', [WorkRecordController::class, 'edit'])
        ->name('work-records.edit');

    Route::put('/work-records/{workRecord}', [WorkRecordController::class, 'update'])
        ->name('work-records.update');

    Route::delete('/work-records/{workRecord}', [WorkRecordController::class, 'destroy'])
        ->name('work-records.destroy');

    // Monthly Reports
    Route::get('/monthly-reports', [MonthlyReportController::class, 'index'])
        ->name('monthly-reports.index');

    // Task Management
    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index');

    Route::get('/tasks/create', [TaskController::class, 'create'])
        ->name('tasks.create');

    Route::post('/tasks', [TaskController::class, 'store'])
        ->name('tasks.store');
    //update Task
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
        ->name('tasks.edit');

    Route::put('/tasks/{task}', [TaskController::class, 'update'])
        ->name('tasks.update');
    // Delete Task
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');


    //tem
    Route::get('/check-user', function () {
        return [
            'user_id' => Auth::id(),
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
        ];
    });
    Route::get('/check-user', function () {
        return [
            'user_id' => Auth::id(),
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,

            'work_records_count' => \Illuminate\Support\Facades\DB::table('work_records')
                ->where('user_id', Auth::id())
                ->count(),

            'tasks_count' => \Illuminate\Support\Facades\DB::table('tasks')
                ->where('user_id', Auth::id())
                ->count(),
        ];
    });

});
