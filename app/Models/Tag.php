<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    // Allow mass assignment for name
    protected $fillable = ['name'];
}
