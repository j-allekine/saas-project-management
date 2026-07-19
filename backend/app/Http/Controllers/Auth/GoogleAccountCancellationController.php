<?php

namespace App\Http\Controllers\Auth;

use App\Auth\PendingGoogleIdentity;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GoogleAccountCancellationController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): Response
    {
        $request->session()->cache()->forget(PendingGoogleIdentity::SESSION_CACHE_KEY);

        return response()->noContent();
    }
}
