<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Proyek;
use App\Services\AuditLogger;
use App\Support\KodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProyekController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $proyekList = Proyek::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('jenis', 'like', "%{$search}%")
                        ->orWhere('penanggung_jawab', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode')
            ->get();

        return view('admin.proyek.index', compact('proyekList', 'search'));
    }

    public function create(): View
    {
        $nextProyek = KodeGenerator::next('proyek', 'kode', 'PRY');
        $nextGudang = KodeGenerator::next('proyek', 'kode', 'GD');
        $penanggungJawabList = Pengguna::where('status', 'Aktif')->orderBy('nama')->get();

        return view('admin.proyek.form', [
            'proyek' => null,
            'nextProyek' => $nextProyek,
            'nextGudang' => $nextGudang,
            'penanggungJawabList' => $penanggungJawabList,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:Proyek,Gudang'],
            'penanggung_jawab' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['nullable', 'date'],
            'estimasi_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama proyek/lokasi wajib diisi.',
            'jenis.required' => 'Jenis lokasi wajib dipilih.',
            'estimasi_selesai.after_or_equal' => 'Estimasi selesai harus sama atau setelah tanggal mulai.',
        ]);

        $prefix = $data['jenis'] === 'Gudang' ? 'GD' : 'PRY';
        $data['kode'] = KodeGenerator::next('proyek', 'kode', $prefix);
        $data['status'] = 'Aktif';

        $proyek = Proyek::create($data);

        AuditLogger::catat(Auth::user(), 'Menambah lokasi/proyek', $proyek->kode . ' - ' . $proyek->nama);

        return redirect()
            ->route('admin.proyek.index')
            ->with('success', "{$proyek->jenis} {$proyek->nama} ({$proyek->kode}) berhasil ditambahkan.");
    }

    public function edit(Proyek $proyek): View
    {
        $penanggungJawabList = Pengguna::where('status', 'Aktif')->orderBy('nama')->get();

        return view('admin.proyek.form', [
            'proyek' => $proyek,
            'nextProyek' => $proyek->kode,
            'nextGudang' => $proyek->kode,
            'penanggungJawabList' => $penanggungJawabList,
        ]);
    }

    public function update(Request $request, Proyek $proyek): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:Proyek,Gudang'],
            'penanggung_jawab' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['nullable', 'date'],
            'estimasi_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $proyek->update($data);

        AuditLogger::catat(Auth::user(), 'Mengubah lokasi/proyek', $proyek->kode . ' - ' . $proyek->nama);

        return redirect()
            ->route('admin.proyek.index')
            ->with('success', "Data {$proyek->nama} berhasil diperbarui.");
    }

    public function toggleStatus(Proyek $proyek): RedirectResponse
    {
        if ($proyek->status === 'Aktif') {
            $proyek->status = 'Nonaktif';
            $pesan = 'Proyek dinonaktifkan';
            $aktivitas = 'Menonaktifkan lokasi/proyek';
        } else {
            $proyek->status = 'Aktif';
            $pesan = 'Proyek diaktifkan';
            $aktivitas = 'Mengaktifkan lokasi/proyek';
        }

        $proyek->save();
        AuditLogger::catat(Auth::user(), $aktivitas, $proyek->kode);

        return redirect()->route('admin.proyek.index')->with('success', $pesan);
    }
}
