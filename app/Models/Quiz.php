<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = ['formation_id', 'title', 'description', 'passing_score'];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }
}
