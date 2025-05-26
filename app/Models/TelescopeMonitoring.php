<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TelescopeMonitoring
 * 
 * @property string $tag
 *
 * @package App\Models
 */
class TelescopeMonitoring extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'telescope_monitoring';
	protected $primaryKey = 'tag';
	public $incrementing = false;
	public $timestamps = false;
}
