<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{

    protected $table = 'criteria';
    protected $fillable = [
        'code',
        'nama',
        'type',
    ];
    public function DMWeights()
    {
        return $this->hasMany(DMWeight::class);
    }

    public function Assesments()
    {
        return $this->hasMany(Assesment::class);
    }
}


