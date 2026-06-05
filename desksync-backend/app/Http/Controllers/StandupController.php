<?php

namespace App\Http\Controllers;

use App\Models\Standup;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Class StandupController
 * Handles standup log history, submission, and modification for authenticated members.
 */
class StandupController extends Controller
{
    use ApiResponse;
    
    /**
     * Display a listing of the authenticated user's standup logs.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $standups = auth()->user()->standups;
        return $this->formatResponse(true, 'Standup history retrieved successfully', $standups);
    }

    /**
     * Store a newly created daily standup report in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'yesterday' => 'required|string',
            'today' => 'required|string',
            'blockers' => 'nullable|string',
        ]);

        $exists = Standup::where('user_id', auth()->id())
        ->whereDate('date', today())
        ->exists();

        if ($exists){
            return $this->formatResponse(false, 'Standup already submitted for today', null, 409);
        }

        $standup = auth()->user()->standups()->create([
            'yesterday' => $request->yesterday,
            'today' => $request->today,
            'blockers' => $request->blockers,
            'date' => today(),
        ]);

        return $this->formatResponse(true, 'Standup submitted successfully', $standup, 201);
    }

    /**
     * Update the specified daily standup report in storage.
     * Restriction: Restricted only to the owner and within the same submission day.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Standup  $standup
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Standup $standup)
    {
        if ($standup->user_id !== auth()->id()) {
            return $this->formatResponse(false, 'Unauthorized access', null, 403);
        }

        if (!Carbon::parse($standup->date)->isToday()){
            return $this->formatResponse(false, 'You can only edit today\'s standup report', null, 400);
        }

        $request->validate([
            'yesterday' => 'sometimes|string',
            'today' => 'sometimes|string',
            'blockers' => 'nullable|string',
        ]);

        $standup->update($request->all());

        return $this->formatResponse(true, 'Standup updated successfully', $standup);
    }
}