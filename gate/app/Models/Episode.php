<?php

namespace App\Models;

use App\Models\Serie;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Episode extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'title',
        'position',
        'video_url',
        'serie_id'
    ];

    public function serie()
    {
        return $this->belongsTo(Serie::class, 'serie_id');
    }
}