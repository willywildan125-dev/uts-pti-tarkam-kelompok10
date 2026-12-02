<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Tim;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BaganController extends Controller
{
    public function index()
    {
        $games = Game::with('tims')
            ->orderBy('Ronde')
            ->orderBy('Id_game')
            ->get();

        $rondes = $games->groupBy('Ronde');
        $winner = $this->resolveFinalWinner($rondes);
        $tims = Tim::orderBy('Nama_tim')->get();

        return view('bagan.index', compact('rondes', 'games', 'winner', 'tims'));
    }

    public function generate(Request $request)
    {
        $isShuffle = $request->boolean('acak');

        $data = $request->validate([
            'tim_ids'       => ['nullable', 'array', 'max:16'],
            'tim_ids.*'     => ['integer', 'exists:tim,id_tim'],
            'acak'          => ['nullable', 'boolean'],
            'lapangan'      => ['nullable', 'string', 'max:30'],
            'tanggal_mulai' => ['nullable', 'date'],
        ]);

        $teamIds = collect($data['tim_ids'] ?? [])->unique()->values();

        if ($teamIds->isEmpty() && $isShuffle) {
            $teamIds = DB::table('bertanding')->distinct()->pluck('Id_tim')->values();
        }

        if ($teamIds->count() < 2) {
            return back()->with('error', 'Pilih minimal 2 tim terlebih dahulu sebelum membuat bagan.');
        }

        if ($isShuffle) {
            $teamIds = $teamIds->shuffle()->values();
        }

        $n = $teamIds->count();
        $p = 1;
        while ($p < $n) {
            $p *= 2;
        }
        $totalRounds = (int) log($p, 2);
        $lapangan = !empty($data['lapangan']) ? $data['lapangan'] : 'Lapangan Utama';
        $baseDate = Carbon::parse($data['tanggal_mulai'] ?? now()->addDay()->format('Y-m-d'))
            ->setTime(15, 30);

        DB::transaction(function () use ($teamIds, $n, $p, $totalRounds, $lapangan, $baseDate) {
            DB::table('bertanding')->delete();
            Game::query()->delete();

            if ($n === $p) {
                // Power of 2: Ronde 1 has $p / 2 matches
                $matchCount = $p / 2;
                for ($m = 0; $m < $matchCount; $m++) {
                    $game = Game::create([
                        'Ronde'    => 1,
                        'Jadwal'   => $baseDate->copy()->addHours($m * 2)->format('Y-m-d H:i:s'),
                        'lapangan' => $lapangan,
                    ]);

                    foreach ([$teamIds[$m * 2], $teamIds[$m * 2 + 1]] as $tid) {
                        DB::table('bertanding')->insert([
                            'Id_game' => $game->Id_game,
                            'Id_tim'  => $tid,
                            'Skor'    => null,
                            'Penalti' => null,
                        ]);
                    }
                }
            } else {
                // Non-power of 2: preliminary matches in Ronde 1, byes in Ronde 2
                $prelimMatches = $n - ($p / 2);
                $byeCount = $p - $n;

                // Teams playing in Ronde 1 are the last (2 * prelimMatches) teams
                $byeTeams = $teamIds->slice(0, $byeCount)->values();
                $prelimTeams = $teamIds->slice($byeCount)->values();

                for ($m = 0; $m < $prelimMatches; $m++) {
                    $game = Game::create([
                        'Ronde'    => 1,
                        'Jadwal'   => $baseDate->copy()->addHours($m * 2)->format('Y-m-d H:i:s'),
                        'lapangan' => $lapangan,
                    ]);

                    foreach ([$prelimTeams[$m * 2], $prelimTeams[$m * 2 + 1]] as $tid) {
                        DB::table('bertanding')->insert([
                            'Id_game' => $game->Id_game,
                            'Id_tim'  => $tid,
                            'Skor'    => null,
                            'Penalti' => null,
                        ]);
                    }
                }

                // Ronde 2 has $p / 4 matches; first $prelimMatches slots wait for Ronde 1 winners,
                // remaining slots are filled with bye teams
                $round2Matches = $p / 4;
                $totalRound2Slots = $p / 2;
                $round2Slots = array_fill(0, $totalRound2Slots, null);

                // Place bye teams in the last $byeCount slots (e.g. for 5 teams: slots 1, 2, 3)
                for ($i = 0; $i < $byeCount; $i++) {
                    $round2Slots[$prelimMatches + $i] = $byeTeams[$i];
                }

                for ($m = 0; $m < $round2Matches; $m++) {
                    $game = Game::create([
                        'Ronde'    => 2,
                        'Jadwal'   => $baseDate->copy()->addDays(7)->addHours($m * 2)->format('Y-m-d H:i:s'),
                        'lapangan' => $lapangan,
                    ]);

                    foreach ([$round2Slots[$m * 2], $round2Slots[$m * 2 + 1]] as $tid) {
                        if ($tid !== null) {
                            DB::table('bertanding')->insert([
                                'Id_game' => $game->Id_game,
                                'Id_tim'  => $tid,
                                'Skor'    => null,
                                'Penalti' => null,
                            ]);
                        }
                    }
                }
            }

            // Create remaining empty rounds up to Final
            $startEmptyRound = ($n === $p) ? 2 : 3;
            for ($r = $startEmptyRound; $r <= $totalRounds; $r++) {
                $matchesInRound = (int) ($p / pow(2, $r));
                for ($m = 0; $m < $matchesInRound; $m++) {
                    Game::create([
                        'Ronde'    => $r,
                        'Jadwal'   => $baseDate->copy()->addDays(($r - 1) * 7)->addHours($m * 2)->format('Y-m-d H:i:s'),
                        'lapangan' => $lapangan,
                    ]);
                }
            }
        });

        $msg = $request->boolean('acak')
            ? 'Bagan pertandingan berhasil diacak dan dibuat otomatis!'
            : 'Bagan pertandingan berhasil dibuat otomatis!';

        return redirect()->route('bagan')->with('success', $msg);
    }

    public function updateSkor(Request $request, Game $game)
    {
        $game->load('tims');

        if ($game->tims->count() < 2) {
            return back()->with('error', 'Pertandingan belum memiliki 2 tim.');
        }

        $data = $request->validate([
            'skor_a'    => ['required', 'integer', 'min:0', 'max:99'],
            'skor_b'    => ['required', 'integer', 'min:0', 'max:99'],
            'penalti_a' => ['nullable', 'integer', 'min:0', 'max:99'],
            'penalti_b' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        $timA = $game->tims[0];
        $timB = $game->tims[1];
        $isDraw = (int) $data['skor_a'] === (int) $data['skor_b'];
        $penaltiA = $isDraw && isset($data['penalti_a']) && $data['penalti_a'] !== '' ? (int) $data['penalti_a'] : null;
        $penaltiB = $isDraw && isset($data['penalti_b']) && $data['penalti_b'] !== '' ? (int) $data['penalti_b'] : null;

        if ($isDraw) {
            if ($penaltiA === null || $penaltiB === null || $penaltiA === $penaltiB) {
                return back()->with('error', 'Skor seri! Masukkan skor penalti yang berbeda untuk menentukan pemenang.');
            }
        }

        DB::table('bertanding')
            ->where('Id_game', $game->Id_game)
            ->where('Id_tim', $timA->id_tim)
            ->update([
                'Skor'    => (int) $data['skor_a'],
                'Penalti' => $penaltiA,
            ]);

        DB::table('bertanding')
            ->where('Id_game', $game->Id_game)
            ->where('Id_tim', $timB->id_tim)
            ->update([
                'Skor'    => (int) $data['skor_b'],
                'Penalti' => $penaltiB,
            ]);

        $winnerId = $this->determineWinnerId(
            $timA->id_tim,
            (int) $data['skor_a'],
            $penaltiA,
            $timB->id_tim,
            (int) $data['skor_b'],
            $penaltiB
        );

        $this->advanceWinnerToNextRound($game, $winnerId, [$timA->id_tim, $timB->id_tim]);

        return redirect()->route('bagan')->with('success', 'Skor pertandingan berhasil disimpan.');
    }

    private function determineWinnerId(int $idA, int $skorA, ?int $penA, int $idB, int $skorB, ?int $penB): ?int
    {
        if ($skorA > $skorB) {
            return $idA;
        }
        if ($skorB > $skorA) {
            return $idB;
        }
        if ($penA !== null && $penB !== null && $penA !== $penB) {
            return $penA > $penB ? $idA : $idB;
        }

        return null;
    }

    private function advanceWinnerToNextRound(Game $currentGame, ?int $winnerId, array $matchTeamIds): void
    {
        if (!$winnerId) {
            return;
        }

        $currentRoundGames = Game::where('Ronde', $currentGame->Ronde)
            ->orderBy('Id_game')
            ->pluck('Id_game')
            ->values();

        $indexInRound = $currentRoundGames->search($currentGame->Id_game);
        if ($indexInRound === false) {
            return;
        }

        $nextRoundGames = Game::where('Ronde', $currentGame->Ronde + 1)
            ->orderBy('Id_game')
            ->get();

        if ($nextRoundGames->isEmpty()) {
            return;
        }

        $targetGame = $nextRoundGames->get((int) floor($indexInRound / 2));
        if (!$targetGame) {
            return;
        }

        DB::table('bertanding')
            ->where('Id_game', $targetGame->Id_game)
            ->whereIn('Id_tim', $matchTeamIds)
            ->delete();

        $alreadyInTarget = DB::table('bertanding')
            ->where('Id_game', $targetGame->Id_game)
            ->where('Id_tim', $winnerId)
            ->exists();

        if (!$alreadyInTarget && DB::table('bertanding')->where('Id_game', $targetGame->Id_game)->count() < 2) {
            DB::table('bertanding')->insert([
                'Id_game' => $targetGame->Id_game,
                'Id_tim'  => $winnerId,
                'Skor'    => null,
                'Penalti' => null,
            ]);
        }
    }

    private function resolveFinalWinner($rondes): ?string
    {
        if ($rondes->isEmpty()) {
            return null;
        }

        $lastRound = $rondes->keys()->max();
        $finalGame = $rondes->get($lastRound)?->first();

        if (!$finalGame || $finalGame->tims->count() < 2) {
            return null;
        }

        $a = $finalGame->tims[0];
        $b = $finalGame->tims[1];

        if ($a->pivot->Skor === null || $b->pivot->Skor === null) {
            return null;
        }

        $winnerId = $this->determineWinnerId(
            $a->id_tim,
            (int) $a->pivot->Skor,
            $a->pivot->Penalti !== null ? (int) $a->pivot->Penalti : null,
            $b->id_tim,
            (int) $b->pivot->Skor,
            $b->pivot->Penalti !== null ? (int) $b->pivot->Penalti : null
        );

        if ($winnerId === $a->id_tim) {
            return $a->Nama_tim;
        }
        if ($winnerId === $b->id_tim) {
            return $b->Nama_tim;
        }

        return null;
    }
}
