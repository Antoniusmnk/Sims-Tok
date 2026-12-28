@extends('layouts.app')

@section('title', 'Input Barang Masuk — SIM-STOK')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 id="page-heading" class="text-2xl font-bold text-slate-900">Input Barang Masuk</h1>
        <p id="page-subtitle" class="text-sm text-slate-500 mt-1">Periksa fisik barang dan surat jalan sebelum menyimpan.</p>
    </div>

    <button type="button"
            id="btn-toggle-offline"
            onclick="toggleSimulasiOffline()"
            class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer shrink-0">
        Simulasi Mode Offline
    </button>
</div>

<div id="offline-alert" class="hidden mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
    Koneksi terputus. Isi tanggal kejadian agar catatan susulan tetap sesuai waktu penerimaan.
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form id="form-barang-masuk" method="POST" action="{{ route('logistik.barang-masuk.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="no_surat_jalan" class="block text-xs font-semibold text-slate-700 mb-1.5">No. Surat Jalan *</label>
                <input id="no_surat_jalan"
                       name="no_surat_jalan"
                       type="text"
                       required
                       value="{{ old('no_surat_jalan') }}"
                       placeholder="No. Surat Jalan"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                <p class="mt-1 text-xs text-slate-500">Boleh memakai nomor yang sama jika 1 surat jalan berisi lebih dari satu material.</p>
            </div>

            <div>
                <label for="id_pemasok" class="block text-xs font-semibold text-slate-700 mb-1.5">Pemasok *</label>
                <select id="id_pemasok"
                        name="id_pemasok"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="">Pemasok</option>
                    @foreach($pemasokList as $pemasok)
                        <option value="{{ $pemasok->id_pemasok }}" @selected((string) old('id_pemasok') === (string) $pemasok->id_pemasok)>
                            {{ $pemasok->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="id_material" class="block text-xs font-semibold text-slate-700 mb-1.5">Material *</label>
                <select id="id_material"
                        name="id_material"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="">Material</option>
                    @foreach($materialList as $mat)
                        <option value="{{ $mat->id_material }}"
                                data-satuan="{{ $mat->satuan }}"
                                data-harga="{{ (float) $mat->harga_satuan }}"
                                @selected((string) old('id_material') === (string) $mat->id_material)>
                            {{ $mat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jumlah" class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah *</label>
                <input id="jumlah"
                       name="jumlah"
                       type="number"
                       step="0.01"
                       min="0.01"
                       required
                       value="{{ old('jumlah') }}"
                       placeholder="Jumlah"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Satuan</label>
                <input id="satuan-otomatis"
                       type="text"
                       disabled
                       value="Otomatis"
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500">
            </div>

            <div>
                <label for="harga_satuan" class="block text-xs font-semibold text-slate-700 mb-1.5">Harga Satuan (Rp) *</label>
                <input id="harga_satuan"
                       name="harga_satuan"
                       type="number"
                       step="1"
                       min="0"
                       required
                       value="{{ old('harga_satuan') }}"
                       placeholder="Harga Satuan"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Total (Rp)</label>
                <input id="total-otomatis"
                       type="text"
                       disabled
                       value="Otomatis"
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500">
            </div>

            <div>
                <label id="label-tanggal" for="tanggal" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Masuk</label>
                <input id="tanggal"
                       name="tanggal"
                       type="date"
                       required
                       value="{{ old('tanggal', now()->toDateString()) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="kondisi" class="block text-xs font-semibold text-slate-700 mb-1.5">Kondisi Barang *</label>
                <select id="kondisi"
                        name="kondisi"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="Baik" @selected(old('kondisi', 'Baik') === 'Baik')>Baik</option>
                    <option value="Retur" @selected(old('kondisi') === 'Retur')>Retur</option>
                </select>
            </div>

            <div>
                <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan</label>
                <input id="catatan"
                       name="catatan"
                       type="text"
                       value="{{ old('catatan') }}"
                       placeholder="Catatan"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('logistik.barang-masuk.index') }}"
               class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                Batal
            </a>
            <button id="btn-submit"
                    type="submit"
                    class="rounded-xl bg-[#1A66FF] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition cursor-pointer">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const OFFLINE_KEY = 'simstok_offline_barang_masuk';
    let simulasiOffline = false;

    const materialSelect = document.getElementById('id_material');
    const satuanInput = document.getElementById('satuan-otomatis');
    const jumlahInput = document.getElementById('jumlah');
    const hargaInput = document.getElementById('harga_satuan');
    const totalInput = document.getElementById('total-otomatis');
    const formEl = document.getElementById('form-barang-masuk');

    function updateTotal() {
        const jml = parseFloat(jumlahInput.value || '0');
        const hrg = parseFloat(hargaInput.value);
        if (jml > 0 && hargaInput.value !== '' && !isNaN(hrg) && hrg >= 0) {
            totalInput.value = 'Rp ' + Math.round(jml * hrg).toLocaleString('id-ID');
        } else {
            totalInput.value = 'Otomatis';
        }
    }

    materialSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        satuanInput.value = opt.dataset.satuan || 'Otomatis';
        hargaInput.value = opt.dataset.harga ?? '';
        updateTotal();
    });

    jumlahInput.addEventListener('input', updateTotal);
    hargaInput.addEventListener('input', updateTotal);

    function isOfflineMode() {
        return simulasiOffline || !navigator.onLine;
    }

    function updateOfflineUI() {
        const offline = isOfflineMode();
        document.getElementById('offline-alert').classList.toggle('hidden', !offline);
        document.getElementById('page-heading').textContent = offline
            ? 'Input Barang Masuk - Koneksi Terputus'
            : 'Input Barang Masuk';
        document.getElementById('page-subtitle').textContent = offline
            ? 'Data disimpan di perangkat dan dikirim otomatis saat tersambung.'
            : 'Periksa fisik barang dan surat jalan sebelum menyimpan.';
        document.getElementById('label-tanggal').textContent = offline
            ? 'Tanggal Kejadian (susulan) *'
            : 'Tanggal Masuk';
        document.getElementById('btn-submit').textContent = offline
            ? 'Simpan di perangkat'
            : 'Simpan';
        document.getElementById('btn-toggle-offline').textContent = simulasiOffline
            ? 'Kembali ke Mode Online'
            : 'Simulasi Mode Offline';
    }

    function toggleSimulasiOffline() {
        simulasiOffline = !simulasiOffline;
        updateOfflineUI();
    }

    formEl.addEventListener('submit', function (e) {
        if (!isOfflineMode()) return;

        e.preventDefault();
        const entry = {
            no_surat_jalan: document.getElementById('no_surat_jalan').value.trim(),
            id_pemasok: document.getElementById('id_pemasok').value,
            id_material: materialSelect.value,
            jumlah: jumlahInput.value,
            harga_satuan: hargaInput.value,
            tanggal: document.getElementById('tanggal').value,
            kondisi: document.getElementById('kondisi').value,
            catatan: document.getElementById('catatan').value.trim(),
        };

        const antrean = JSON.parse(localStorage.getItem(OFFLINE_KEY) || '[]');
        antrean.push(entry);
        localStorage.setItem(OFFLINE_KEY, JSON.stringify(antrean));

        window.location.href = '{{ route("logistik.barang-masuk.index") }}';
    });

    window.addEventListener('online', updateOfflineUI);
    window.addEventListener('offline', updateOfflineUI);
    document.addEventListener('DOMContentLoaded', () => {
        if (materialSelect.value) {
            const opt = materialSelect.options[materialSelect.selectedIndex];
            satuanInput.value = opt.dataset.satuan || 'Otomatis';
            updateTotal();
        }
        updateOfflineUI();
    });
</script>
@endpush
