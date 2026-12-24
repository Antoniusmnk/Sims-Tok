<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $logs = AuditLog::with('pengguna')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('aktivitas', 'like', "%{$search}%")
                        ->orWhere('data_ref', 'like', "%{$search}%")
                        ->orWhereHas('pengguna', function ($uq) use ($search) {
                            $uq->where('nama', 'like', "%{$search}%")
                                ->orWhere('username', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('waktu')
            ->paginate(15)
            ->withQueryString();

        return view('admin.audit-log.index', compact('logs', 'search'));
    }
}
