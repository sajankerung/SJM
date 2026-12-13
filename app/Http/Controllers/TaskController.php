<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    //Display tasks belonging to the logged-in user


    public function index(Request $request)
    {
        $userId = Auth::id();

        // Get selected filter
        $filter = $request->query('status', 'All');

        // Get search keyword
        $search = $request->query('search', '');

        if (!is_string($search)) {
            $search = '';
        }
        $search = trim($search);

        // Get selected sorting option
        $sort = $request->query('sort', 'newest');

        // Allow only valid sorting options
        if (!in_array($sort, ['newest', 'oldest', 'deadline_asc', 'deadline_desc'])) {
            $sort = 'newest';
        }

        // Allow only valid filter options
        if (!in_array($filter, ['All', 'Pending', 'Completed'])) {
            $filter = 'All';
        }

        // Get tasks belonging to the logged-in user
        $query = Task::where('user_id', $userId);

        // Apply selected filter
        if ($filter !== 'All') {
            $query->where('status', $filter);
        }

        // Apply search
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;

            case 'deadline_asc':
                $query->orderByRaw('deadline IS NULL ASC')
                    ->orderBy('deadline', 'asc');
                break;

            case 'deadline_desc':
                $query->orderByRaw('deadline IS NULL ASC')
                    ->orderBy('deadline', 'desc');
                break;

            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Get sorted tasks
        $tasks = $query->get();


        // Summary counts (always show all tasks)
        $totalTasks = Task::where('user_id', $userId)->count();

        $pendingTasks = Task::where('user_id', $userId)
            ->where('status', 'Pending')
            ->count();

        $completedTasks = Task::where('user_id', $userId)
            ->where('status', 'Completed')
            ->count();

        // Count overdue tasks
        $overdueTasks = Task::where('user_id', $userId)
            ->where('status', 'Pending')
            ->whereDate('deadline', '<', today())
            ->count();

        // Count pending tasks due tomorrow
        $tomorrowTasks = Task::where('user_id', $userId)
            ->where('status', 'Pending')
            ->whereDate('deadline', today()->addDay())
            ->count();

        return view('tasks.index', compact(
            'tasks',
            'totalTasks',
            'pendingTasks',
            'completedTasks',
            'overdueTasks',
            'tomorrowTasks',
            'filter',
            'sort',
            'search'
        ));
    }



    // Display the Add Task form
    public function create()
    {
        return view('tasks.create');
    }

    // Save a new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
            'status' => 'required|in:Pending,Completed',
        ]);

        Task::create([...$validated, 'user_id' => Auth::id(),]);

        return redirect()
            ->route('tasks.index')
            ->with('success', __('Task added successfully!'));
    }


    // Display the Edit Task form
    public function edit($id)
    {
        // Find the task belonging to the logged-in user
        $task = Task::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    // Update an existing task
    public function update(Request $request, $id)
    {
        // Find the task belonging to the logged-in user
        $task = Task::where('user_id', Auth::id())
            ->findOrFail($id);

        // Validate updated information
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date',
            'status' => 'required|in:Pending,Completed',
        ]);

        // Save changes
        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', __('Task updated successfully!'));
    }


    // Delete an existing task
    public function destroy($id)
    {
        // Find the task belonging to the logged-in user
        $task = Task::where('user_id', Auth::id())
            ->findOrFail($id);

        // Delete the task
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', __('Task deleted successfully!'));
    }
}
