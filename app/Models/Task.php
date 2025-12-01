<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;
    protected $table = 'tasks';
    protected $primaryKey = 'tasks_id';
    protected $fillable = [
        'title',
        'description',
        'priority',
    ];
}
