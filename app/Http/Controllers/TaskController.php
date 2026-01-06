<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->tasks; // Return JSON untuk AJAX
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task = Task::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
        ]);

        return response()->json($task);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $task->update(['is_completed' => !$task->is_completed]);
        return response()->json($task);
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $task->delete();
        return response()->json(['success' => true]);
    }

    public function showPage(Request $request)
    {
        $tasks = $request->user()->tasks;
        return view('dashboard.tasks', compact('tasks'));
    }
}
