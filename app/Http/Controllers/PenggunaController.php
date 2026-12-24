<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public const PERAN_OPTIONS = [
        'administrator' => 'Administrator',
        'logistik' => 'Petugas Logistik',
        'mandor' => 'Mandor',
        'manajemen' => 'Manajemen Proyek',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $penggunaList = Pengguna::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('peran', 'like', "%{$search}%");
                });
            })
            ->orderBy('id_pengguna')
            ->get();

        return view('admin.pengguna.index', compact('penggunaList', 'search'));
    }

    public function create(): View
    {
        return view('admin.pengguna.form', [
            'pengguna' => null,
            'peranOptions' => self::PERAN_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:pengguna,username'],
            'email' => ['nullable', 'email', 'max:255', 'unique:pengguna,email'],
            'kata_sandi' => ['required', 'string', 'min:6'],
            'peran' => ['required', Rule::in(array_keys(self::PERAN_OPTIONS))],
            'status' => ['required', 'in:Aktif,Nonaktif'],
            'catatan' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.unique' => 'Email sudah digunakan.',
            'kata_sandi.required' => 'Kata sandi awal wajib diisi.',
            'kata_sandi.min' => 'Kata sandi minimal 6 karakter.',
            'peran.required' => 'Peran pengguna wajib dipilih.',
        ]);

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'username' => strtolower($data['username']),
            'email' => ($data['email'] ?? null) ?: null,
            'kata_sandi' => Hash::make($data['kata_sandi']),
            'peran' => $data['peran'],
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        AuditLogger::catat(Auth::user(), 'Membuat akun pengguna', $pengguna->username);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', "Akun pengguna {$pengguna->nama} ({$pengguna->username}) berhasil dibuat.");
    }

    public function edit(Pengguna $pengguna): View
    {
        return view('admin.pengguna.form', [
            'pengguna' => $pengguna,
            'peranOptions' => self::PERAN_OPTIONS,
        ]);
    }

    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('pengguna', 'username')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('pengguna', 'email')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'peran' => ['required', Rule::in(array_keys(self::PERAN_OPTIONS))],
            'status' => ['required', 'in:Aktif,Nonaktif'],
            'catatan' => ['nullable', 'string'],
        ]);

        if ($pengguna->id_pengguna === Auth::id() && $data['status'] === 'Nonaktif') {
            return back()
                ->withInput()
                ->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang login.']);
        }

        $pengguna->update([
            'nama' => $data['nama'],
            'username' => strtolower($data['username']),
            'email' => ($data['email'] ?? null) ?: null,
            'peran' => $data['peran'],
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        AuditLogger::catat(Auth::user(), 'Mengubah akun pengguna', $pengguna->username);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', "Data pengguna {$pengguna->nama} berhasil diperbarui.");
    }

    public function showResetPassword(Pengguna $pengguna): View
    {
        return view('admin.pengguna.reset-password', compact('pengguna'));
    }

    public function resetPassword(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $data = $request->validate([
            'kata_sandi' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'kata_sandi.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi.min' => 'Kata sandi baru minimal 6 karakter.',
            'kata_sandi.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $pengguna->kata_sandi = Hash::make($data['kata_sandi']);
        $pengguna->save();

        AuditLogger::catat(Auth::user(), 'Mereset kata sandi pengguna', $pengguna->username);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', "Kata sandi untuk {$pengguna->nama} berhasil direset.");
    }
}
