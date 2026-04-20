<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrientationOption extends Model
{
    use HasFactory;

    protected $fillable = ['orientation_question_id', 'domain_id', 'option_text', 'points'];

    public function question()
    {
        return $this->belongsTo(OrientationQuestion::class, 'orientation_question_id');
    }

    public function domain()
    {
        return $this->belongsTo(Domain::class);
    }
}
