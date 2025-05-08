<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Package extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $keyType = 'string';

    public function items()
    {
        return $this->hasMany(PackageItem::class, 'package_id');
    }
}
