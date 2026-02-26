<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LifeGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'progress',
        'description',
    ];
}
