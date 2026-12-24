@extends('layouts.pantas')

@section('title', 'Input RAB & Nota')
@section('page_title', 'Input Item RAB & Nota Belanja')
@section('page_subtitle', 'Pencatatan anggaran kebutuhan material proyek (multi-item) dan realisasi belanja di toko mitra.')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4 mb-4">
    <!-- Kolom Kiri: Form Tambah Banyak Item RAB -->
    <div class="col-lg-7">
        <div class="card-pantas h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Tambah Banyak Item Kebutuhan RAB</h6>
                <button type="button" id="btnTambahBaris" class="btn btn-sm text-white fw-semibold" style="background-color: var(--caramel, #B87333);">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Baris Item
                </button>
            </div>

            <form action="{{ url('/keuangan/rab') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Proyek Bedah Rumah (Berlaku untuk semua item di bawah)</label>
                    <select name="id_proyek" class="form-select" required>
                        @foreach($proyek_list as $p)
                            <option value="{{ $p->id_proyek }}">{{ $p->id_proyek }} — {{ $p->nama_proyek_bedah_rumah }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="rab-items-container">
                    <div class="rab-row border rounded-3 p-3 mb-2 position-relative" style="background-color: #FAF7F4; border-color: #E7DCD1 !important;">
                        <div class="row g-2 mb-2">
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold mb-1">Kategori</label>
                                <input type="text" name="items[0][kategori_rab]" class="form-control form-control-sm" placeholder="Material Struktur" required>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold mb-1">Nama Item / Barang</label>
                                <input type="text" name="items[0][nama_item_rab]" class="form-control form-control-sm" placeholder="Semen Portland 50kg" required>
                            </div>
                        </div>
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Satuan</label>
                                <input type="text" name="items[0][satuan_rab]" class="form-control form-control-sm" placeholder="Sak" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold mb-1">Qty</label>
                                <input type="number" name="items[0][qty_rab]" class="form-control form-control-sm" min="1" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold mb-1">Harga Satuan (Rp)</label>
                                <input type="number" name="items[0][harga_satuan_rab]" class="form-control form-control-sm" min="0" required>
                            </div>
                            <div class="col-md-2 text-end">
                                <button type="button" class="btn btn-outline-danger btn-sm w-100 btn-hapus-baris" disabled title="Minimal 1 baris">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit & Penutup Form yang Sebelumnya Hilang -->
                <button type="submit" class="btn w-100 text-white fw-semibold py-2 mt-2" style="background-color: var(--coffee-dark, #3E2723);">
                    <i class="bi bi-save me-1"></i>Simpan Semua Item RAB
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Form Input Nota Belanja Toko -->
    <div class="col-lg-5">
        <div class="card-pantas h-100">
            <h6 class="fw-bold mb-3">Catat Nota Belanja Material Toko</h6>
            <form action="{{ url('/keuangan/nota') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Nota</label>
                        <input type="text" name="no_nota" class="form-control" placeholder="NT-2602-01" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Belanja</label>
                        <input type="date" name="tgl_belanja" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Proyek Tujuan</label>
                        <select name="id_proyek" class="form-select" required>
                            @foreach($proyek_list as $p)
                                <option value="{{ $p->id_proyek }}">{{ $p->id_proyek }} — {{ $p->nama_proyek_bedah_rumah }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Toko Mitra</label>
                        <select name="id_toko" class="form-select" required>
                            @foreach($toko_list as $t)
                                <option value="{{ $t->id_toko }}">{{ $t->nama_toko }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Referensi Item RAB</label>
                    <select name="kode_rab" class="form-select" required>
                        @foreach($rab_list as $r)
                            <option value="{{ $r->kode_rab }}">{{ $r->kode_rab }} — {{ $r->nama_item_rab }} (Rp {{ number_format($r->harga_satuan_rab, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Qty Beli Riil</label>
                        <input type="number" name="qty_belanja" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Harga Satuan Riil (Rp)</label>
                        <input type="number" name="harga_satuan_riil" class="form-control" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn w-100 text-white fw-semibold py-2" style="background-color: var(--caramel, #B87333);">
                    Simpan Transaksi Nota
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIndex = 1;
    const container = document.getElementById('rab-items-container');
    const btnTambah = document.getElementById('btnTambahBaris');

    function updateDeleteButtons() {
        const rows = container.querySelectorAll('.rab-row');
        rows.forEach((row) => {
            const btn = row.querySelector('.btn-hapus-baris');
            btn.disabled = rows.length === 1;
        });
    }

    btnTambah.addEventListener('click', function () {
        const template = `
            <div class="rab-row border rounded-3 p-3 mb-2 position-relative" style="background-color: #FAF7F4; border-color: #E7DCD1 !important;">
                <div class="row g-2 mb-2">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold mb-1">Kategori</label>
                        <input type="text" name="items[${rowIndex}][kategori_rab]" class="form-control form-control-sm" placeholder="Material Atap" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold mb-1">Nama Item / Barang</label>
                        <input type="text" name="items[${rowIndex}][nama_item_rab]" class="form-control form-control-sm" placeholder="Nama barang..." required>
                    </div>
                </div>
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Satuan</label>
                        <input type="text" name="items[${rowIndex}][satuan_rab]" class="form-control form-control-sm" placeholder="Pcs / Sak" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Qty</label>
                        <input type="number" name="items[${rowIndex}][qty_rab]" class="form-control form-control-sm" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Harga Satuan (Rp)</label>
                        <input type="number" name="items[${rowIndex}][harga_satuan_rab]" class="form-control form-control-sm" min="0" required>
                    </div>
                    <div class="col-md-2 text-end">
                        <button type="button" class="btn btn-outline-danger btn-sm w-100 btn-hapus-baris" title="Hapus baris">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', template);
        rowIndex++;
        updateDeleteButtons();
    });

    container.addEventListener('click', function (e) {
        const btnHapus = e.target.closest('.btn-hapus-baris');
        if (btnHapus && !btnHapus.disabled) {
            btnHapus.closest('.rab-row').remove();
            updateDeleteButtons();
        }
    });
});
</script>
@endsection