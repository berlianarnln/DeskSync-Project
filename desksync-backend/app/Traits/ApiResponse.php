<?php

namespace App\Traits;

/**
 * Trait ApiResponse
 * Provides standardized JSON response formatting utility for API controllers.
 */
trait ApiResponse
{
    /**
     * Format and return a standardized JSON response structure.
     *
     * @param  bool  $success  Indicates whether the API operation was successful or not
     * @param  string  $message  A descriptive message outlining the result of the operation
     * @param  mixed|null  $data  The payload data to be returned in the response body (defaults to null)
     * @param  int  $code  The HTTP status code for the response (defaults to 200)
     * @return \Illuminate\Http\JsonResponse
     */
    protected function formatResponse($success, $message, $data = null, $code = 200)
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data
        ], $code);
    }
}