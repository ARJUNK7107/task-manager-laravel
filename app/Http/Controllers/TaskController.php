<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
   public function index(Request $request)
{
    $query = auth()->user()->tasks()->latest();

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $tasks = $query->paginate(10)->withQueryString();

    return view('tasks.index', compact('tasks'));
}


    public function create()
    {
        return view('tasks.create');

    }

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'status' => 'required|in:Pending,In Progress,Completed',
        'due_date' => 'nullable|date',
    ]);

    auth()->user()->tasks()->create([
        'title' => $request->title,
        'description' => $request->description,
        'status' => $request->status,
        'due_date' => $request->due_date,
    ]);

    return redirect()->route('tasks.index')
        ->with('success', 'Task created successfully.');
}

   public function edit(Task $task)
{
    if ($task->user_id !== auth()->id()) {
        abort(403);
    }

    return view('tasks.edit', compact('task'));
}

    public function update(Request $request, Task $task)
{
    
    if ($task->user_id !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'title' => 'required|string|max:255',
        'status' => 'required|string',
        'due_date' => 'nullable|date',
    ]);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'status' => $request->status,
        'due_date' => $request->due_date,
    ]);


    return redirect()->route('tasks.index')
        ->with('success', 'Task updated successfully.');
}


    public function destroy(Task $task)
{
    
    if ($task->user_id !== auth()->id()) {
        abort(403);
    }

    $task->delete();

    return redirect()->route('tasks.index')
        ->with('success', 'Task deleted successfully.');
}
}
