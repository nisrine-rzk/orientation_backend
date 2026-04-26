<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $fillable = ['domain_id', 'title', 'description', 'image'];

    public function domain()
    {
        return $this->belongsTo(Domain::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}
