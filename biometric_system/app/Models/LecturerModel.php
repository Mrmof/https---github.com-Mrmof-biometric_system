<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LecturerModel extends Model
{
    protected $table = 'lecturer'; // Specify the table name if different from the default
    protected $fillable = ['fullname', 'email', 'department', 'password']; // Specify the fillable attributes

    // You can add relationships, scopes, or other model methods here as needed
}
