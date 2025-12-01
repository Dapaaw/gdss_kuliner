<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DMWeight extends Model
{
    protected $table = 'dm_weights';
    protected $fillable = [
        'user_id',
        'kriteria_id',
        'weight',
    ];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
