<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classifica extends Model
{
    protected $table = 'classificas';

    protected $fillable = [
        'user_id',
        'torneo_id',
        'punti'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }
}