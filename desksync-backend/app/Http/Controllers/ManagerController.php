<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Standup;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

/**
 * Class ManagerController
 * Handles administrative actions for managerial roles to monitor members, tasks, and reports.
 */
class ManagerController extends Controller
{
    use ApiResponse;

    /**
     * Retrieve a list of all registered members.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function members()
    {
        $members = User::where('role', 'member')->get();
        return $this->formatResponse(true, 'All members retrieved successfully', $members);
    }

    /**
     * Retrieve today's standup reports from all members.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function todayStandups()
    {
        $standups = Standup::whereDate('date', today())->with('user')->get();
        return $this->formatResponse(true, 'Today\'s standups from all members retrieved', $standups);
    }

    /**
     * Retrieve all tasks assigned across members.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function tasks()
    {
        $tasks = Task::with('user')->get();
        return $this->formatResponse(true, 'All members\' tasks retrieved successfully', $tasks);
    }
}