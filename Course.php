<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    // Thêm 'slug' vào mảng fillable
    protected $fillable = [
        'name', 
        'slug', 
        'price', 
        'status', 
        'image', 
        'description'
    ];
}