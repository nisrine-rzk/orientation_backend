<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrientationOption extends Model
{
    use HasFactory;

    protected $fillable = ['orientation_question_id', 'option_text', 'domain_id', 'points'];

    protected $casts = [
        'option_text' => 'array',
    ];

    public function question()
    {
        return $this->belongsTo(OrientationQuestion::class, 'orientation_question_id');
    }

    public function domain()
    {
        return $this->belongsTo(Domain::class);
    }
}
