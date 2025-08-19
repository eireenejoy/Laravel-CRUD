<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Display the task list   
    public function index()
    {
        $tasks = auth()->check()
            ? auth()->user()->taskList()->get()
            : collect();
        return view('home', compact('tasks'));
    }

    // Add task
    public function addTask(Request $request)
    {
        $taskInput = $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        // Sanitize inputs
        $taskInput['title'] = strip_tags($taskInput['title']);
        $taskInput['user_id'] = auth()->id();

        // Add input to database
        Task::create($taskInput); 

        return redirect('/');
    }

    // Show edit form
    public function editTask(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }
        return view('edit_task', compact('task'));
    }

    // Update task
    public function updateTask(Task $task, Request $request)
    {
        if (auth()->user()->id !== $task->user_id) {
            return redirect('/');
        }

        $taskInput = $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $taskInput['title'] = strip_tags($taskInput['title']);
        $taskInput['user_id'] = auth()->id();
        
        $task->update($taskInput);
        return redirect('/');
    }

    // Delete task
    public function deleteTask(Task $task)
    {
        if (auth()->user()->id === $task->user_id) {
            $task->delete();
        }
        return redirect('/');
    }
}
