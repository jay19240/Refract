<?php

namespace App\Models;

use App\Models\Episode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Serie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'cover',
        'year',
        'min_age',
        'last_ep'
    ];

    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }
}