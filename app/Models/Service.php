<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Tambahkan baris ini biar error MassAssignment-nya ilang
    protected $fillable = ['name', 'price', 'duration'];
}
