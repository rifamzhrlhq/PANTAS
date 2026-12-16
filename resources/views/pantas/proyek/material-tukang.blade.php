@extends('layouts.pantas')

@section('title', 'Kekurangan RAB & Tukang')
@section('breadcrumb', 'Kekurangan RAB & Tukang')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Daftar Kekurangan Kebutuhan Material RAB</h6>
                <span class="badge badge-netral">{{ $kekurangan_rab->count() }} Item</span>
            </div>
            <div class="widget-body table-responsive">
                <table class="table table-pantas table-bordered mb-0 searchable-table">
                    <thead>
                        <tr>
                            <th>Proyek</th>
                            <th>Item Material</th>
                            <th>RAB</th>
                            <th>Terpenuhi</th>
                            <th>Kurang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kekurangan_rab as $kr)
                        <tr>
                            <td class="fw-bold">{{ $kr->id_proyek }}</td>
                            <td>
                                <div>{{ $kr->nama_item_rab }}</div>
                                <small class="text-muted">{{ $kr->kategori_rab }}</small>
                            </td>
                            <td>{{ $kr->jumlah_rencana_rab }} {{ $kr->satuan_rab }}</td>
                            <td>{{ $kr->jumlah_terpenuhi }} {{ $kr->satuan_rab }}</td>
                            <td>
                                @if($kr->sisa_kekurangan == 0)
                                    <span class="badge badge-aman">Terpenuhi</span>
                                @else
                                    <span class="badge badge-peringatan">Kurang {{ $kr->sisa_kekurangan }} {{ $kr->satuan_rab }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kebutuhan material RAB.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Kanan: Evaluasi Kinerja Tukang -->
    <div class="col-lg-6">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Evaluasi Kinerja Tukang & Deadline</h6>
                <span class="badge badge-netral">{{ $kinerja_tukang->count() }} Tim Tukang</span>
            </div>
            <div class="widget-body table-responsive">
                <table class="table table-pantas table-bordered mb-0 searchable-table">
                    <thead>
                        <tr>
                            <th>Ketua Tukang</th>
                            <th>Proyek</th>
                            <th>Fisik</th>
                            <th>Sisa Hari</th>
                            <th>Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kinerja_tukang as $kt)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $kt->nama_ketua_tukang }}</div>
                                <small class="text-muted">{{ $kt->keahlian_tukang }}</small>
                            </td>
                            <td>{{ $kt->id_proyek }}</td>
                            <td>{{ $kt->progres_fisik_persen }}%</td>
                            <td>{{ $kt->sisa_hari_deadline }} hr</td>
                            <td>
                                @if($kt->predikat_kinerja == 'Selesai Tepat Waktu' || $kt->predikat_kinerja == 'On-Track')
                                    <span class="badge badge-aman">{{ $kt->predikat_kinerja }}</span>
                                @else
                                    <span class="badge badge-bahaya">{{ $kt->predikat_kinerja }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kinerja tukang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection