<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['formation_id', 'title', 'description', 'duration'];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
}
