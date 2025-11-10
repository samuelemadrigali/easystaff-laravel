<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBoatRequest;
use App\Http\Resources\BoatResource;
use App\Http\Resources\PaginatedResource;
use App\Models\Boat;
use Illuminate\Http\JsonResponse;

class BoatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return new JsonResponse(
            new PaginatedResource(
                BoatResource::collection(Boat::paginate())
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBoatRequest $request)
    {
        $newBoat = new Boat;
        $newBoat = $this->prepareBoat($newBoat, $request);
        $newBoat->save();

        return new JsonResponse(new BoatResource($newBoat), JsonResponse::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Boat $boat)
    {
        return new JsonResponse(new BoatResource($boat->load('company')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBoatRequest $request, Boat $boat)
    {
        $boat = $this->prepareBoat($boat, $request);
        $boat->save();

        return new JsonResponse(new BoatResource($boat));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Boat $boat)
    {
        $boat->delete();

        return new JsonResponse(null, JsonResponse::HTTP_NO_CONTENT);
    }

    private function prepareBoat(Boat $boat, $request): Boat
    {
        $boat->name = $request->validated('name');
        $boat->description = $request->validated('description');
        $boat->capacity = $request->validated('capacity');
        $boat->company_id = $request->validated('company_id');

        return $boat;
    }
}
