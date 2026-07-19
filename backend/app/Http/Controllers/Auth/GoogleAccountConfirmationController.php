<?php

namespace App\Http\Controllers\Auth;

use App\Auth\PendingGoogleIdentity;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleAccountConfirmationController extends Controller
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

        try {
            $user = DB::transaction(function () use ($identity): User {
                $user = new User([
                    'name' => $identity['name'],
                    'email' => $identity['email'],
                    'password' => Str::random(64),
                    'google_id' => $identity['provider_id'],
                ]);
                $user->email_verified_at = now();
                $user->save();

                return $user;
            });
        } catch (QueryException $exception) {
            if (! $this->isUniqueConstraintViolation($exception)) {
                throw $exception;
            }

            Log::warning('Google account creation conflicted with an existing User.', [
                'reason' => 'unique_identity',
                'exception' => $exception::class,
            ]);

            return response()->json([
                'message' => 'This Google account is already in use.',
            ], 409);
        }

        $request->session()->cache()->forget(PendingGoogleIdentity::SESSION_CACHE_KEY);
        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'user' => $user->only(['name', 'email']),
        ], 201);
    }

    private function isUniqueConstraintViolation(QueryException $exception): bool
    {
        return in_array((string) $exception->getCode(), ['23000', '23505'], true)
            || str_contains($exception->getMessage(), 'UNIQUE constraint failed')
            || str_contains($exception->getMessage(), 'Duplicate entry');
    }
}
