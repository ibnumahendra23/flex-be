<?php

namespace App\Repositories\Dashboard\UserPackageItem;

use App\Models\User;
use App\Models\UserPackageItem;

interface UserPackageItemRepositoryInterface
{
    public function update(User $user, string $package_item_id): User;
    public function findActiveUserPackageItem(User $user): ?UserPackageItem;
    public function assignPackageItemToUser(User $user, string $package_item_id): UserPackageItem;
}
