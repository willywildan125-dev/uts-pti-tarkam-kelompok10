<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimSayaController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('tim');
        $tim = $user->tim;

        if ($tim) {
            $tim->load([
                'pemain' => fn ($q) => $q->orderBy('No_punggung'),
                'staff'  => fn ($q) => $q->orderBy('Jabatan'),
            ]);
        }

        return view('manajemen.tim-saya', compact('user', 'tim'));
    }

    public function storePemain(Request $request)
    {
        $tim = $this->requireAssignedTim();

        $data = $request->validate([
            'Nama_pemain' => ['required', 'string', 'max:30', 'unique:pemain,Nama_pemain'],
            'Posisi'      => ['required', 'string', 'max:30'],
            'No_punggung' => ['required', 'integer', 'min:1', 'max:99'],
            'Status'      => ['required', 'in:aktif,cedera,sakit'],
        ]);

        $tim->pemain()->create($data);

        return redirect()->route('tim-saya.index')->with('success', 'Pemain berhasil ditambahkan.');
    }

    public function updatePemain(Request $request, Pemain $pemain)
    {
        $tim = $this->requireAssignedTim();
        abort_if($pemain->Id_tim !== $tim->id_tim, 403);

        $data = $request->validate([
            'Status' => ['required', 'in:aktif,cedera,sakit'],
        ]);

        $pemain->update($data);

        return redirect()->route('tim-saya.index')->with('success', 'Status pemain ' . $pemain->Nama_pemain . ' berhasil diperbarui.');
    }

    public function destroyPemain(Pemain $pemain)
    {
        $tim = $this->requireAssignedTim();
        abort_if($pemain->Id_tim !== $tim->id_tim, 403);

        $pemain->delete();

        return redirect()->route('tim-saya.index')->with('success', 'Pemain berhasil dihapus.');
    }

    public function storeStaff(Request $request)
    {
        $tim = $this->requireAssignedTim();

        $data = $request->validate([
            'Nama_staff' => ['required', 'string', 'max:30'],
            'Jabatan'    => ['required', 'string', 'max:30'],
        ]);

        $tim->staff()->create($data);

        return redirect()->route('tim-saya.index')->with('success', 'Pelatih / staff berhasil ditambahkan.');
    }

    public function updateStaff(Request $request, Staff $staff)
    {
        $tim = $this->requireAssignedTim();
        abort_if($staff->Id_tim !== $tim->id_tim, 403);

        $data = $request->validate([
            'Nama_staff' => ['required', 'string', 'max:30'],
            'Jabatan'    => ['required', 'string', 'max:30'],
        ]);

        $staff->update($data);

        return redirect()->route('tim-saya.index')->with('success', 'Data pelatih / staff berhasil diperbarui.');
    }

    public function destroyStaff(Staff $staff)
    {
        $tim = $this->requireAssignedTim();
        abort_if($staff->Id_tim !== $tim->id_tim, 403);

        $staff->delete();

        return redirect()->route('tim-saya.index')->with('success', 'Pelatih / staff berhasil dihapus.');
    }

    private function requireAssignedTim()
    {
        $tim = Auth::user()->tim;
        abort_if(!$tim, 403, 'Tim Anda belum ditetapkan oleh Operator.');

        return $tim;
    }
}
