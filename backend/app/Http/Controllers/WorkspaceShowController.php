<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\JsonResponse;

class WorkspaceShowController extends Controller
{
    public function __invoke(Workspace $workspace): JsonResponse
    {
        return response()->json([
            'id' => $workspace->id,
            'name' => $workspace->name,
            'role' => $workspace->pivot->role,
        ]);
    }
}
