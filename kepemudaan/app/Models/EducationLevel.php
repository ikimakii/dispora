<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationLevel extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'sort_order', 'is_active'];
}
