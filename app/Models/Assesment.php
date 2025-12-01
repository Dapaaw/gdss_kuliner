<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assesment extends Model
{
    protected $table = 'assessments';
    protected $fillable = [
        'user_id',
        'alternative_id',
        'criterion_id',
        'value',
    ];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Alternatif()
    {
        return $this->belongsTo(Alternatif::class);
    }

    public function Kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
