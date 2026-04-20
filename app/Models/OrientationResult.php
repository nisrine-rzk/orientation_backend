<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrientationResult extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'primary_domain_id', 'scores'];

    protected $casts = [
        'scores' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function primaryDomain()
    {
        return $this->belongsTo(Domain::class, 'primary_domain_id');
    }
}
