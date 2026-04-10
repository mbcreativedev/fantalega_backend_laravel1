<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\User;
use App\Models\Classifica;

class TorneoController extends Controller
{
    public function index()
    {        
        return Torneo::with('classifiche.user')->get();
    }

    public function show($id)
    {
        return Torneo::with(['classifiche.user'])->findOrFail($id);
    }

    public function join($id)
    {
        $torneo = Torneo::with('classifiche')->findOrFail($id);
        $user = User::firtsOrFail(); // temporaneo

        // controllo posti
        if ($torneo->classifiche->count() >= $torneo->posti_max) {
            return response()->json(['error' => 'Torneo pieno'], 400);
        }

        // già iscritto?
        $exists = Classifica::where('user_id', $user->id)
            ->where('torneo_id', $torneo->id)
            ->exists();

        if ($exists) {
            return response()->json(['error' => 'Sei già iscritto'], 400);
        }

        Classifica::create([
            'user_id' => $user->id,
            'torneo_id' => $torneo->id,
            'punti' => 0
        ]);

        return response()->json(['message' => 'Iscritto!']);
    }
}