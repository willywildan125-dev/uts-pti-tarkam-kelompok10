<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use App\Models\Tim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TimController extends Controller
{
    public function index()
    {
        $tims = Tim::with(['pemain' => fn ($q) => $q->orderBy('No_punggung'), 'staff'])
            ->orderBy('Nama_tim')
            ->get();

        return view('tim.index', compact('tims'));
    }

    public function show(Tim $tim)
    {
        $tim->load([
            'pemain' => fn ($q) => $q->orderBy('No_punggung'),
            'staff' => fn ($q) => $q->orderBy('Jabatan'),
        ]);

        return view('tim.show', compact('tim'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Nama_tim' => ['required', 'string', 'max:30', 'unique:tim,Nama_tim'],
            'asal'     => ['required', 'string', 'max:30'],
            'logo'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Tim::create($data);

        return redirect()->route('tim.index')->with('success', 'Tim berhasil ditambahkan.');
    }

    public function update(Request $request, Tim $tim)
    {
        $data = $request->validate([
            'Nama_tim' => ['required', 'string', 'max:30', 'unique:tim,Nama_tim,' . $tim->id_tim . ',id_tim'],
            'asal'     => ['required', 'string', 'max:30'],
            'logo'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($tim->logo) {
                Storage::disk('public')->delete($tim->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $tim->update($data);

        return redirect()->route('tim.index')->with('success', 'Data tim berhasil diperbarui.');
    }

    public function destroy(Tim $tim)
    {
        $hasMatches = DB::table('bertanding')->where('Id_tim', $tim->id_tim)->exists();
        if ($hasMatches) {
            return redirect()->route('tim.index')
                ->with('error', 'Tim tidak dapat dihapus karena sudah terdaftar pada jadwal pertandingan.');
        }

        if ($tim->logo) {
            Storage::disk('public')->delete($tim->logo);
        }

        $tim->delete();

        return redirect()->route('tim.index')->with('success', 'Tim berhasil dihapus.');
    }

    public function updateSanksi(Request $request, Pemain $pemain)
    {
        $data = $request->validate([
            'aksi'   => ['nullable', 'in:tambah_kuning,kurangi_kuning,tambah_merah,reset'],
            'Sanksi' => ['nullable', 'in:kartu_kuning,kartu_merah'],
        ]);

        $kartuKuning = $pemain->kartu_kuning;
        $kartuMerah = $pemain->kartu_merah;

        if (!empty($data['aksi'])) {
            match ($data['aksi']) {
                'tambah_kuning' => $kartuKuning++,
                'kurangi_kuning' => $kartuKuning = max(0, $kartuKuning - 1),
                'tambah_merah' => $kartuMerah++,
                'reset' => [$kartuKuning, $kartuMerah] = [0, 0],
            };
        } else {
            $sanksiInput = $data['Sanksi'] ?? null;
            if ($sanksiInput === 'kartu_kuning') {
                $kartuKuning++;
            } elseif ($sanksiInput === 'kartu_merah') {
                $kartuMerah = max(1, $kartuMerah);
            } else {
                $kartuKuning = 0;
                $kartuMerah = 0;
            }
        }

        Pemain::saveKartu((int) $pemain->Id_pemain, $kartuKuning, $kartuMerah);

        return back()->with('success', 'Sanksi pemain ' . $pemain->Nama_pemain . ' berhasil diperbarui.');
    }
}
