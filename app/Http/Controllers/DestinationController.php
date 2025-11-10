<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDestinationRequest;
use App\Http\Resources\DestinationResource;
use App\Http\Resources\PaginatedResource;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return new JsonResponse(
            new PaginatedResource(
                DestinationResource::collection(Destination::paginate())
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDestinationRequest $request)
    {
        $newDestination = new Destination;

        $newDestination->name = $request->validated('name');
        $newDestination->description = $request->validated('description', null);

        DB::transaction(function () use ($newDestination, $request) {
            $newDestination->save();
            if ($request->has('companyIds')) {
                $newDestination->companies()->sync($request->validated('companyIds'));
            }
        });

        return new JsonResponse(new DestinationResource($newDestination->load('companies')), JsonResponse::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Destination $destination)
    {
        return new JsonResponse(new DestinationResource($destination->load('companies')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreDestinationRequest $request, Destination $destination)
    {
        $destination->name = $request->validated('name');
        $destination->description = $request->validated('description', null);

        DB::transaction(function () use ($destination, $request) {
            $destination->save();
            if ($request->has('companyIds')) {
                $destination->companies()->sync($request->validated('companyIds'));
            }
        });

        return new JsonResponse(new DestinationResource($destination->load('companies')));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Destination $destination)
    {
        $destination->delete();

        return new JsonResponse(null, JsonResponse::HTTP_NO_CONTENT);
    }
}
