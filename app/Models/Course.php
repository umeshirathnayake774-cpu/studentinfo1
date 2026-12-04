<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Course
 * 
 * @property int $id
 * @property string $coursecode
 * @property string $description
 * @property int $credits
 *
 * @package App\Models
 */
class Course extends Model
{
	protected $table = 'course';
	public $timestamps = false;

	protected $casts = [
		'credits' => 'int'
	];

	protected $fillable = [
		'coursecode',
		'description',
		'credits'
	];
}
