<?php

namespace App\Http\Controllers;

use App\Models\Tim;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RoleController extends Controller
{
    public function index()
    {
        $users = User::with('tim')->orderBy('role')->orderBy('Nama_user')->get();
        $tims = Tim::orderBy('Nama_tim')->get();

        return view('operator.role', compact('users', 'tims'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Nama_user' => ['required', 'string', 'max:30'],
            'email'     => ['required', 'email', 'max:30', 'unique:user,email'],
            'password'  => ['required', Password::min(6)],
            'role'      => ['required', 'in:operator,manager'],
            'Id_tim'    => ['nullable', 'integer', 'exists:tim,id_tim'],
        ]);

        User::create([
            'Nama_user' => $data['Nama_user'],
            'email'     => $data['email'],
            'password'  => $data['password'],
            'role'      => $data['role'],
            'Id_tim'    => $data['role'] === 'manager' ? ($data['Id_tim'] ?: null) : null,
        ]);

        return redirect()->route('role.index')->with('success', 'Akun berhasil dibuat.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'Nama_user' => ['sometimes', 'required', 'string', 'max:30'],
            'email'     => ['sometimes', 'required', 'email', 'max:30', 'unique:user,email,' . $user->Id_user . ',Id_user'],
            'password'  => ['nullable', Password::min(6)],
            'role'      => ['required', 'in:operator,manager'],
            'Id_tim'    => ['nullable', 'integer', 'exists:tim,id_tim'],
        ]);

        $payload = [
            'role'   => $data['role'],
            'Id_tim' => $data['role'] === 'manager' ? ($data['Id_tim'] ?: null) : null,
        ];

        if (isset($data['Nama_user'])) {
            $payload['Nama_user'] = $data['Nama_user'];
        }
        if (isset($data['email'])) {
            $payload['email'] = $data['email'];
        }
        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $user->update($payload);

        return redirect()->route('role.index')->with('success', 'Data akun ' . $user->Nama_user . ' berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->Id_user === Auth::id()) {
            return redirect()->route('role.index')->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('role.index')->with('success', 'Akun berhasil dihapus.');
    }
}
