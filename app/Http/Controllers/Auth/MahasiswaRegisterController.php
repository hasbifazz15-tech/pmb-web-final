<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class MahasiswaRegisterController extends Controller
{
    public function create()
    {
        return view('auth.mahasiswa-register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'mahasiswa',
            ]);

            Pendaftaran::create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['name'],
                'status' => 'draft',
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect()->route('mahasiswa.pendaftaran')
            ->with('success', 'Akun berhasil dibuat. Silakan lengkapi formulir pendaftaran.');
    }
}
