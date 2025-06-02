<?php

namespace App\Http\Controllers\Dashboard;

use App\Services\Dashboard\PackageService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Dashboard\PackageResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Package",
 *     description="Package endpoints"
 * )
 */
class PackageController extends Controller
{
    protected $service;
    protected string $moduleName = 'package';

    public function __construct(PackageService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/package",
     *     tags={"Package"},
     *     summary="List all packages",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Packages fetched successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/PackageResource")),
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
            paginate_with_resource(PackageResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * @OA\Get(
     *     path="/api/package/{id}",
     *     tags={"Package"},
     *     summary="Show a package",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Package fetched successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/PackageResource"),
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

        return ResponseHelper::success(
            new PackageResource($res),
            ModuleLangHelper::get($this->moduleName, 'show')
        );
    }

    /**
     * @OA\Schema(
     *     schema="PackageResource",
     *     type="object",
     *     @OA\Property(property="id", type="integer", example=1),
     *     @OA\Property(property="name", type="string", example="Basic"),
     *     @OA\Property(property="description", type="string", example="Basic package description."),
     *     @OA\Property(property="package_items", type="array", @OA\Items(ref="#/components/schemas/PackageItemResource")),
     *     @OA\Property(property="features", type="string", example="Feature list"),
     *     @OA\Property(property="created_at", type="string", format="date-time"),
     *     @OA\Property(property="updated_at", type="string", format="date-time")
     * )
     */
}
