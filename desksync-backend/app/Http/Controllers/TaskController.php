<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

/**
 * Class TaskController
 * Handles CRUD operations for task tracking management.
 */
class TaskController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of tasks belonging to the authenticated user.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $tasks = auth()->user()->tasks;
        return $this->formatResponse(true, 'Task retrieved succesfully', $tasks);
    }

    /**
     * Store a newly created task in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:todo,in_progress,done',
        ]);

        $task = auth()->user()->tasks()->create($request->all());

        return $this->formatResponse(true, 'Task created succesfully', $task, 201);
    }

    /**
     * Update the specified task record in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== auth()->id()){
            return $this->formatResponse(false, 'Unauthorized access to this task', null, 403);
        }

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:todo,in_progress,done',
            'due_date' => 'nullable|date',
        ]);

        $task->update($request->all());

        return $this->formatResponse(true, 'Task updated successfully', $task);
    }

    /**
     * Remove the specified task record from storage.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Task $task)
    {
        if ($task->user_id !== auth()->id()){
            return $this->formatResponse(false, 'unauthorized access to this task', null, 403);
        }

        $task->delete();

        return $this->formatResponse(true, 'Task deleted succesfully');
    }
}