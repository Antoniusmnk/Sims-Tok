<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    private function routePrefix(): string
    {
        return match (Auth::user()?->peran) {
            'mandor' => 'mandor',
            'manajemen' => 'manajemen',
            default => 'logistik',
        };
    }

    public function index(): View
    {
        $notifikasiList = Notifikasi::with('material')
            ->where('id_pengguna', Auth::id())
            ->orderBy('dibaca')
            ->orderByDesc('waktu')
            ->get();

        return view('shared.notifikasi.index', [
            'notifikasiList' => $notifikasiList,
            'routePrefix' => $this->routePrefix(),
        ]);
    }

    public function markRead(Notifikasi $notifikasi): RedirectResponse
    {
        if ($notifikasi->id_pengguna !== Auth::id()) {
            abort(403);
        }

        $notifikasi->update(['dibaca' => true]);

        return redirect()->route($this->routePrefix() . '.notifikasi.index');
    }

    public function markAllRead(): RedirectResponse
    {
        Notifikasi::where('id_pengguna', Auth::id())
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return redirect()
            ->route($this->routePrefix() . '.notifikasi.index')
            ->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
