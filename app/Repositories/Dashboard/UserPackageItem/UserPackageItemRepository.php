<?php

namespace App\Repositories\Dashboard\UserPackageItem;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\PackageItem;
use App\Models\UserPackageItem;

class UserPackageItemRepository implements UserPackageItemRepositoryInterface
{
    public function update(User $user, string $package_item_id): User
    {
        DB::transaction(function () use ($user, $package_item_id) {
            UserPackageItem::where('user_id', $user->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            UserPackageItem::create([
                'user_id' => $user->id,
                'package_item_id' => $package_item_id,
                'is_active' => true,
            ]);
        });

        return $user->load(['userPackageItem' => fn($q) => $q->where('is_active', true)]);
    }

    public function findActiveUserPackageItem(User $user): ?UserPackageItem
    {
        return UserPackageItem::with('packageItem')
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->first();
    }

    public function assignPackageItemToUser(User $user, string $package_item_id): UserPackageItem
    {
        return UserPackageItem::create([
            'user_id' => $user->id,
            'package_item_id' => $package_item_id,
            'is_active' => true,
        ]);
    }
}
