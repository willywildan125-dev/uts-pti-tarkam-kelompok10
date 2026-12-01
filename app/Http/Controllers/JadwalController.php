<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function __invoke()
    {
        $games = DB::table('game')
            ->orderBy('Jadwal')
            ->get()
            ->map(function ($game) {
                $game->tims = DB::table('bertanding')
                    ->join('tim', 'bertanding.Id_tim', '=', 'tim.id_tim')
                    ->where('bertanding.Id_game', $game->Id_game)
                    ->select('tim.id_tim', 'tim.Nama_tim', 'bertanding.Skor', 'bertanding.Penalti')
                    ->get();
                return $game;
            });

        return view('jadwal', compact('games'));
    }
}