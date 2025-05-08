<?php

namespace App\Repositories\Dashboard\PackageItem;

use App\Models\PackageItem;

class PackageItemRepository implements PackageItemRepositoryInterface
{
    public function findFirstPackageItem(): PackageItem
    {
        return PackageItem::first();
    }
}
