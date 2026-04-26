<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'icon'];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
    ];

    public function options()
    {
        return $this->hasMany(OrientationOption::class);
    }

    public function results()
    {
        return $this->hasMany(OrientationResult::class, 'primary_domain_id');
    }

    public function formations()
    {
        return $this->hasMany(Formation::class);
    }
}
