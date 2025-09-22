<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class Community extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'user_id',
        'reply_to',
        'comunity_group_id',
        'type',
        'title',
        'content',
        'name',
        'url',
        'path',
        'likes',
        'dis_likes',
        'comments',
        'views',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function group()
    {
        return $this->belongsTo(CommunityGroup::class, 'comunity_group_id');
    }

    /**
     * Apply any filters in the form ['status'=>'new', 'category'=>'X', …].
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if ($value === null || $value === '' || $value === 'all') {
                continue;
            }

            if (Schema::hasColumn($this->getTable(), $field)) {
                $query->where($field, $value);
            }
        }

        return $query;
    }

    /**
     * Apply a free-text search across name/email/phone.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $search  = str_replace(',', '.', $search);

        $query->where(function (Builder $q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
        });

        return $query;
    }

    /**
     * Apply multiple sort instructions as ['col1'=>'asc','col2'=>'desc']
     */
    public function scopeSorts(Builder $query, array $sorts): Builder
    {
        foreach ($sorts as $column => $dir) {
            $direction = strtolower($dir) === 'asc' ? 'asc' : 'desc';
            if (Schema::hasColumn($this->getTable(), $column)) {
                $query->orderBy($column, $direction);
            }
        }

        return $query;
    }
}
