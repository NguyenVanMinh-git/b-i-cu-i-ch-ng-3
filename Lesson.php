<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    // Cho phép lưu các trường này vào DB
    protected $fillable = [
        'course_id', 
        'title', 
        'content'
    ];

    // Thiết lập quan hệ ngược lại với Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}