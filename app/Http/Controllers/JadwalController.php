<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Tim;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function index()
    {
        $games = Game::with('tims')
            ->orderBy('Ronde')
            ->orderBy('Jadwal')
            ->orderBy('Id_game')
            ->get();

        $rondes = $games->groupBy('Ronde');
        $tims = Tim::orderBy('Nama_tim')->get();

        return view('jadwal.index', compact('games', 'rondes', 'tims'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Ronde'    => ['required', 'integer', 'min:1', 'max:5'],
            'tanggal'  => ['required', 'date'],
            'jam'      => ['required', 'date_format:H:i'],
            'lapangan' => ['required', 'string', 'max:30'],
            'tim_a'    => ['nullable', 'integer', 'exists:tim,id_tim'],
            'tim_b'    => ['nullable', 'integer', 'exists:tim,id_tim', 'different:tim_a'],
        ]);

        $jadwal = Carbon::parse($data['tanggal'] . ' ' . $data['jam'])->format('Y-m-d H:i:s');

        $game = Game::create([
            'Ronde'    => $data['Ronde'],
            'Jadwal'   => $jadwal,
            'lapangan' => $data['lapangan'],
        ]);

        foreach (array_filter([$data['tim_a'] ?? null, $data['tim_b'] ?? null]) as $timId) {
            DB::table('bertanding')->insert([
                'Id_game' => $game->Id_game,
                'Id_tim'  => $timId,
                'Skor'    => null,
                'Penalti' => null,
            ]);
        }

        return back()->with('success', 'Jadwal pertandingan berhasil ditambahkan.');
    }

    public function update(Request $request, Game $game)
    {
        $data = $request->validate([
            'Ronde'    => ['sometimes', 'required', 'integer', 'min:1', 'max:5'],
            'tanggal'  => ['required', 'date'],
            'jam'      => ['required', 'date_format:H:i'],
            'lapangan' => ['required', 'string', 'max:30'],
            'tim_a'    => ['nullable', 'integer', 'exists:tim,id_tim'],
            'tim_b'    => ['nullable', 'integer', 'exists:tim,id_tim', 'different:tim_a'],
        ]);

        $jadwal = Carbon::parse($data['tanggal'] . ' ' . $data['jam'])->format('Y-m-d H:i:s');

        $game->update([
            'Ronde'    => $data['Ronde'] ?? $game->Ronde,
            'Jadwal'   => $jadwal,
            'lapangan' => $data['lapangan'],
        ]);

        if ($request->hasAny(['tim_a', 'tim_b'])) {
            $newTeamIds = array_values(array_filter([
                $data['tim_a'] ?? null,
                $data['tim_b'] ?? null,
            ]));

            $existing = DB::table('bertanding')
                ->where('Id_game', $game->Id_game)
                ->get()
                ->keyBy('Id_tim');

            DB::table('bertanding')->where('Id_game', $game->Id_game)->delete();

            foreach ($newTeamIds as $timId) {
                $prev = $existing->get($timId);
                DB::table('bertanding')->insert([
                    'Id_game' => $game->Id_game,
                    'Id_tim'  => $timId,
                    'Skor'    => $prev?->Skor,
                    'Penalti' => $prev?->Penalti,
                ]);
            }
        }

        return back()->with('success', 'Jadwal pertandingan berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        $game->delete();

        return back()->with('success', 'Jadwal pertandingan berhasil dihapus.');
    }
}
