<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use App\Services\AuditLogger;
use App\Support\KodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PemasokController extends Controller
{
    private function routePrefix(): string
    {
        return Auth::user()?->peran === 'logistik' ? 'logistik' : 'admin';
    }

    private function isAdmin(): bool
    {
        return Auth::user()?->peran === 'administrator';
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $pemasokList = Pemasok::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('telepon', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode')
            ->get();

        return view('master.pemasok.index', [
            'pemasokList' => $pemasokList,
            'search' => $search,
            'routePrefix' => $this->routePrefix(),
            'isAdmin' => $this->isAdmin(),
        ]);
    }

    public function create(): View
    {
        return view('master.pemasok.form', [
            'pemasok' => null,
            'routePrefix' => $this->routePrefix(),
            'isAdmin' => $this->isAdmin(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'kontak_person' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama pemasok wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'alamat.required' => 'Alamat pemasok wajib diisi.',
        ]);

        $data['kode'] = KodeGenerator::next('pemasok', 'kode', 'SUP');
        $data['status'] = 'Aktif';

        $pemasok = Pemasok::create($data);

        AuditLogger::catat(Auth::user(), 'Menambah data pemasok', $pemasok->kode . ' - ' . $pemasok->nama);

        return redirect()
            ->route($this->routePrefix() . '.pemasok.index')
            ->with('success', "Pemasok {$pemasok->nama} ({$pemasok->kode}) berhasil ditambahkan.");
    }

    public function edit(Pemasok $pemasok): View
    {
        return view('master.pemasok.form', [
            'pemasok' => $pemasok,
            'routePrefix' => $this->routePrefix(),
            'isAdmin' => $this->isAdmin(),
        ]);
    }

    public function update(Request $request, Pemasok $pemasok): RedirectResponse
    {
        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'kontak_person' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ];

        if ($this->isAdmin()) {
            $rules['status'] = ['required', 'in:Aktif,Nonaktif'];
        }

        $data = $request->validate($rules);

        if (! $this->isAdmin()) {
            unset($data['status']);
        }

        $pemasok->update($data);

        AuditLogger::catat(Auth::user(), 'Mengubah data pemasok', $pemasok->kode . ' - ' . $pemasok->nama);

        return redirect()
            ->route($this->routePrefix() . '.pemasok.index')
            ->with('success', "Data pemasok {$pemasok->nama} berhasil diperbarui.");
    }

    public function toggleStatus(Pemasok $pemasok): RedirectResponse
    {
        if (! $this->isAdmin()) {
            abort(403, 'Hanya administrator yang dapat mengubah status pemasok.');
        }

        $pemasok->status = $pemasok->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $pemasok->save();

        $aksi = $pemasok->status === 'Aktif' ? 'Mengaktifkan pemasok' : 'Menonaktifkan pemasok';
        AuditLogger::catat(Auth::user(), $aksi, $pemasok->kode);

        return redirect()
            ->route('admin.pemasok.index')
            ->with('success', "Status pemasok {$pemasok->nama} diubah menjadi {$pemasok->status}.");
    }
}
