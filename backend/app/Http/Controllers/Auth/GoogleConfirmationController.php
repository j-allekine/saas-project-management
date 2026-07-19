<?php

namespace App\Http\Controllers\Auth;

use App\Auth\PendingGoogleIdentity;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoogleConfirmationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $identity = $request->session()->cache()->get(PendingGoogleIdentity::SESSION_CACHE_KEY);

        if (! is_array($identity)) {
            $request->session()->cache()->forget(PendingGoogleIdentity::SESSION_CACHE_KEY);

            return response()->json([
                'message' => PendingGoogleIdentity::FAILURE_MESSAGE,
            ], 404);
        }

        return response()->json([
            'name' => $identity['name'],
            'email' => $identity['email'],
        ]);
    }
}
