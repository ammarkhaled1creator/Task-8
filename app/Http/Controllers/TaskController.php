<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    
    public function index()
    {
        $tasks = Task::with('category')->get();

        return response()->json($tasks, 200);
    }

   
    public function store(Request $request)
    {
        $task = Task::create($request->all());

        $task->load('category');

        return response()->json($task, 201);
    }

    
    public function show(Task $task)
    {
        $task->load('category');

        return response()->json($task, 200);
    }


    public function update(Request $request, Task $task)
    {
        $task->update($request->all());

        $task->load('category');

        return response()->json($task, 200);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            "message" => "Task deleted successfully"
        ], 200);
    }
}