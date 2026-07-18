<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkspaceIndexController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $workspaces = $request->user()->workspaces()
            ->get()
            ->map(fn ($workspace): array => [
                'id' => $workspace->id,
                'name' => $workspace->name,
                'role' => $workspace->pivot->role,
            ])
            ->values();

        return response()->json($workspaces);
    }
}
