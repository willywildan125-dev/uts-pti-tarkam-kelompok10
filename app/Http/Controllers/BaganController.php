<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class BaganController extends Controller
{
    public function __invoke()
    {
        $rondes = DB::table('game')
            ->orderBy('Ronde')
            ->orderBy('Jadwal')
            ->get()
            ->map(function ($game) {
                $game->tims = DB::table('bertanding')
                    ->join('tim', 'bertanding.Id_tim', '=', 'tim.id_tim')
                    ->where('bertanding.Id_game', $game->Id_game)
                    ->select('tim.Nama_tim', 'bertanding.Skor')
                    ->get();
                return $game;
            })
            ->groupBy('Ronde');

        return view('bagan', compact('rondes'));
    }
}