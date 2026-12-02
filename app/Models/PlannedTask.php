<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlannedTask extends Model
{
    protected $table = 'planned_tasks';

    protected $fillable = ['task', 'weekday', 'daypart', 'planned', 'detail'];

    protected $casts = ['planned' => 'boolean'];
}
