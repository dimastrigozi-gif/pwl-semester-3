<?php

namespace App\Modules\Tournaments\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tournaments\Models\Tournament;
use App\Modules\Tournaments\Resources\TournamentResource;
use Illuminate\Http\JsonResponse;

class TournamentApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            TournamentResource::collection(Tournament::all())->resolve()
        );
    }

    public function show($id): JsonResponse
    {
        $tournament = Tournament::findOrFail($id);

        return response()->json((new TournamentResource($tournament))->resolve());
    }
}
