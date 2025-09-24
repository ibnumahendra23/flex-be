<?php

namespace App\Services\Dashboard;

use App\Exceptions\TranslatableException;
use App\Models\Calculator;
use App\Models\CalculatorMaterial;
use App\Models\CalculatorReceipt;
use App\Repositories\Dashboard\Calculator\CalculatorRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class CalculatorService
{

    public function __construct(
        protected CalculatorRepositoryInterface $repository
    ) {}

    // =================================== Calculator ===================================\\
    public function listCalculators(Request $request): LengthAwarePaginator
    {
        return $this->repository->listCalculators($request);
    }

    public function showCalculator($calculator): Collection
    {
        return $this->repository->getCalculatorByIds([$calculator->id]);
    }

    public function storeCalculator($request): Calculator
    {
        return $this->repository->storeCalculator($request);
    }

    public function updateCalculator($calculator, $request): Calculator
    {
        return $this->repository->updateCalculator($calculator, $request);
    }

    public function destroyCalculator(array $ids, bool $force = false): Collection
    {
        $calculators = $this->repository->getCalculatorByIds($ids);
        foreach ($calculators as $lead) {
            $this->repository->destroyCalculator($lead, $force);
        }

        return $calculators;
    }

    // =================================== Material ===================================\\
    public function listMaterials(Calculator $calculator, Request $request): LengthAwarePaginator
    {
        if ($this->repository->getCalculatorByIds([$calculator->id])->isEmpty()) {
            return throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        };
        return $this->repository->listMaterials($calculator, $request);
    }

    public function showMaterial($calculator, $material): Collection
    {
        if ($this->repository->getCalculatorByIds([$calculator->id])->isEmpty()) {
            return throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        };
        return $this->repository->getCalculatorMaterialByIds([$material->id]);
    }

    public function storeMaterial($calculator, $request): CalculatorMaterial
    {
        if ($this->repository->getCalculatorByIds([$calculator->id])->isEmpty()) {
            return throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        };
        return $this->repository->storeMaterial($calculator, $request);
    }

    public function updateMaterial($calculator, $material, $request): CalculatorMaterial
    {
        if ($this->repository->getCalculatorByIds([$calculator->id])->isEmpty()) {
            return throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        };
        return $this->repository->updateMaterial($material, $request);
    }

    public function destroyMaterial($calculator, array $ids, bool $force = false): Collection
    {
        if ($this->repository->getCalculatorByIds([$calculator->id])->isEmpty()) {
            return throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        };
        $materials = $this->repository->getCalculatorMaterialByIds($ids);
        foreach ($materials as $material) {
            $this->repository->destroyMaterial($material, $force);
        }

        return $materials;
    }

    // =================================== Receipt ===================================\\
    public function listCalculatorReceipt(Calculator $calculator, Request $request): LengthAwarePaginator
    {
        if ($this->repository->getCalculatorByIds([$calculator->id])->isEmpty()) {
            return throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        };
        return $this->repository->listCalculatorReceipt($calculator, $request);
    }
    public function updateCalculatorReceipt($calculator, $request): CalculatorReceipt
    {
        if ($this->repository->getCalculatorByIds([$calculator->id])->isEmpty()) {
            return throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        };
        return $this->repository->updateCalculatorReceipt($calculator, $request);
    }
}
