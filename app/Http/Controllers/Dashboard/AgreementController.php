<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\AgreementService;

class AgreementController extends Controller
{
    protected $service;
    protected string $moduleName = 'agreement';

    public function __construct(AgreementService $agreementService)
    {
        $this->service = $agreementService;
    }

    public function listAgreements()
    {
        
    }
}
