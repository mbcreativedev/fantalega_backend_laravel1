<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
    protected $table = 'torneos';

    protected $fillable = [
        'nome',
        'descrizione',
        'quota_iscrizione',
        'montepremi',
        'posti_max',
        'immagine',
        'data_inizio',
        'data_fine',
        'attivo'
    ];


    public function users()
    {
        return $this->belongsToMany(User::class, 'partecipaciones');
    }

    public function classifiche()
    {
        return $this->hasMany(Classifica::class);
    }
}