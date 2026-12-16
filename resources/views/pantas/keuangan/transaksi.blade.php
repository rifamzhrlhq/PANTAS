@extends('layouts.pantas')

@section('title', 'Input RAB & Nota')
@section('page_title', 'Input Item RAB & Nota Belanja')
@section('page_subtitle', 'Pencatatan anggaran kebutuhan material proyek dan realisasi belanja di toko mitra.')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Form Tambah Item RAB -->
    <div class="col-lg-6">
        <div class="card-pantas h-100">
            <h6 class="fw-bold mb-3">Tambah Item Kebutuhan RAB</h6>
            <form action="{{ url('/keuangan/rab') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Proyek Bedah Rumah</label>
                    <select name="id_proyek" class="form-select" required>
                        @foreach($proyek_list as $p)
                            <option value="{{ $p->id_proyek }}">{{ $p->id_proyek }} — {{ $p->nama_proyek_bedah_rumah }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Kode RAB</label>
                        <input type="text" name="kode_rab" class="form-control" placeholder="RAB-010" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <input type="text" name="kategori_rab" class="form-control" placeholder="Material Struktur / Atap" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Item Material / Jasa</label>
                    <input type="text" name="nama_item_rab" class="form-control" placeholder="Semen Portland 50kg" required>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Satuan</label>
                        <input type="text" name="satuan_rab" class="form-control" placeholder="Sak" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Qty</label>
                        <input type="number" name="qty_rab" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan_rab" class="form-control" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn w-100 text-white fw-semibold py-2" style="background-color: var(--coffee-dark);">
                    Simpan Item RAB
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Form Input Nota Belanja Toko -->
    <div class="col-lg-6">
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
                            <option value="{{ $r->kode_rab }}">{{ $r->kode_rab }} — {{ $r->nama_item_rab }} (Pagu: Rp {{ number_format($r->harga_satuan_rab, 0, ',', '.') }})</option>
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
                <button type="submit" class="btn w-100 text-white fw-semibold py-2" style="background-color: var(--caramel);">
                    Simpan Transaksi Nota
                </button>
            </form>
        </div>
    </div>
</div>
@endsection