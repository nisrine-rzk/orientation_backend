<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrientationQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['question_text'];

    protected $casts = [
        'question_text' => 'array',
    ];

    public function options()
    {
        return $this->hasMany(OrientationOption::class);
    }
}
