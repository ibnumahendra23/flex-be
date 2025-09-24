<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Services\Dashboard\CompanyService;
use App\Http\Requests\Dashboard\Company\StoreCompanyRequest;
use App\Http\Requests\Dashboard\Company\UpdateCompanyRequest;

/**
 * @OA\Tag(
 *     name="Company",
 *     description="Company endpoints"
 * )
 */
class CompanyController extends Controller
{
    protected string $moduleName = 'company';
    protected $service;

    public function __construct(CompanyService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/company",
     *     tags={"Company"},
     *     summary="List all companies",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Companies fetched successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/CompanyResource")),
     *                 @OA\Property(property="links", type="object"),
     *                 @OA\Property(property="meta", type="object")
     *             ),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(CompanyResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * @OA\Get(
     *     path="/api/company/{id}",
     *     tags={"Company"},
     *     summary="Show a company",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Company fetched successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/CompanyResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function show($id): JsonResponse
    {
        $res = $this->service->show($id);
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    /**
     * @OA\Post(
     *     path="/api/company",
     *     tags={"Company"},
     *     summary="Create a new company",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/StoreCompanyRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Created",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Company created."),
     *             @OA\Property(property="result", ref="#/components/schemas/CompanyResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="code", type="integer", example=422),
     *             @OA\Property(property="message", type="string", example="Validation error."),
     *             @OA\Property(property="result", type="null", example=null),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example={"name": "The name field is required."})
     *         )
     *     )
     * )
     */
    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $res = $this->service->store($request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    /**
     * @OA\Put(
     *     path="/api/company/{id}",
     *     tags={"Company"},
     *     summary="Update a company",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdateCompanyRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Company updated."),
     *             @OA\Property(property="result", ref="#/components/schemas/CompanyResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="code", type="integer", example=422),
     *             @OA\Property(property="message", type="string", example="Validation error."),
     *             @OA\Property(property="result", type="null", example=null),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example={"name": "The name field is required."})
     *         )
     *     )
     * )
     */
    public function update(UpdateCompanyRequest $request, $id): JsonResponse
    {
        // dd($request->validated());
        $res = $this->service->update($id, $request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    /**
     * @OA\Delete(
     *     path="/api/company/{id}",
     *     tags={"Company"},
     *     summary="Delete a company",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Deleted")
     * )
     */
    public function destroy($id): JsonResponse
    {
        $res = $this->service->destroy($id);
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'destroy'));
    }
}
