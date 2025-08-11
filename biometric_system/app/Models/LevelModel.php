<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LevelModel extends Model
{
    protected $table = 'level'; // Specify the table name if different from the default
    protected $fillable = ['program', 'level']; // Specify the fillable attributes

    
}
