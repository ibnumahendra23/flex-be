<?php

namespace App\Repositories\Dashboard\PackageItem;

use App\Models\PackageItem;

interface PackageItemRepositoryInterface
{
    public function findFirstPackageItem(): ?PackageItem;
}
