<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\RequestFeatureService;
use Illuminate\Http\Request;

class RequestFeatureController extends Controller
{
    protected $service;
    protected string $moduleName = 'request-feature';

    public function __construct(RequestFeatureService $requestFeatureService)
    {
        $this->service = $requestFeatureService;
    }
}
