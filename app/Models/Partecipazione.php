<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partecipazione extends Model
{
    protected $table = 'partecipaciones';

    protected $fillable = [
        'user_id',
        'torneo_id'
    ];
}