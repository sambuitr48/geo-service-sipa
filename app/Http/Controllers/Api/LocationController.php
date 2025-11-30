<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Location\StoreUserLocationRequest;
use App\Models\UserLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    // POST /api/v1/user/location
    public function store(StoreUserLocationRequest $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->only(['latitude','longitude','accuracy','source','recorded_at']);
        $data['user_id'] = $user->id;
        $data['recorded_at'] = $data['recorded_at'] ?? now();

        $location = UserLocation::create($data);

        return response()->json([
            'success' => true,
            'data' => $location
        ], 201);
    }

    // GET /api/v1/user/location/last
    public function last(Request $request): JsonResponse
    {
        $user = $request->user();

        $last = UserLocation::where('user_id', $user->id)
                ->orderBy('recorded_at','desc')
                ->first();

        return response()->json(['data' => $last]);
    }
}
