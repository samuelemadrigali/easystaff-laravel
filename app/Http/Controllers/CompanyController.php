<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Requests\UpdateVisibilityCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\PaginatedResource;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    public function index(): JsonResponse
    {
        return new JsonResponse(
            new PaginatedResource(
                CompanyResource::collection(Company::paginate())
            )
        );
    }

    public function show(Company $company): JsonResponse
    {
        return new JsonResponse(new CompanyResource($company->load(['boats', 'destinations'])));
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        dd($request->all());
        $newCompany = new Company;

        $newCompany = $this->prepareCompany($newCompany, $request);

        DB::transaction(function () use ($newCompany, $request) {
            $newCompany->save();
            if ($request->has('destinationIds')) {
                $newCompany->destinations()->sync($request->validated('destinationIds'));
            }
        });

        return new JsonResponse(new CompanyResource($newCompany), JsonResponse::HTTP_CREATED);
    }

    public function update(UpdateCompanyRequest $request, Company $company): JsonResponse
    {
        $company = $this->prepareCompany($company, $request);

        DB::transaction(function () use ($company, $request) {
            $company->save();
            if ($request->has('destinationIds')) {
                $company->destinations()->sync($request->validated('destinationIds'));
            }
        });

        return new JsonResponse(new CompanyResource($company));
    }

    public function updateVisibility(UpdateVisibilityCompanyRequest $request, Company $company): JsonResponse
    {
        $company->is_visible = $request->validated('isVisible');
        $company->save();

        return new JsonResponse(new CompanyResource($company));
    }

    public function destroy(Company $company): JsonResponse
    {
        $company->delete();

        return new JsonResponse(null, JsonResponse::HTTP_NO_CONTENT);
    }

    private function prepareCompany(Company $company, $request): Company
    {
        $company->name = $request->validated('name');
        $company->logo = $request->validated('logo');
        $company->code = $request->validated('code');
        $company->priority = $request->validated('priority');
        $company->is_visible = $request->validated('isVisible', true);

        return $company;
    }
}
