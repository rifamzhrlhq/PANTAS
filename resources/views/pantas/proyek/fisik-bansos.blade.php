@extends('layouts.pantas')

@section('title', 'Milestone, Serah Terima & Bansos')
@section('breadcrumb', 'Milestone, Serah Terima & Bansos')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Monitoring Tahapan Milestone Fisik -->
    <div class="col-lg-6">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Monitoring Tahapan Milestone Fisik</h6>
                <span class="badge badge-netral">{{ $daftar_milestone->count() }} Tahapan</span>
            </div>
            <div class="widget-body table-responsive">
                <table class="table table-pantas table-bordered mb-0 searchable-table">
                    <thead>
                        <tr>
                            <th>Proyek</th>
                            <th>Tahapan Fisik</th>
                            <th>Bobot</th>
                            <th>Target</th>
                            <th>Status / Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($daftar_milestone as $ms)
                        <tr>
                            <td class="fw-bold">{{ $ms->id_proyek }}</td>
                            <td>{{ $ms->nama_tahapan_ms }}</td>
                            <td>{{ $ms->bobot_persen_ms }}%</td>
                            <td>{{ $ms->tgl_target_ms }}</td>
                            <td>
                                @if($ms->status_ms == 'Selesai')
                                    <span class="badge {{ $ms->tgl_selesai_ms > $ms->tgl_target_ms ? 'badge-peringatan' : 'badge-aman' }}">
                                        Selesai ({{ $ms->tgl_selesai_ms }})
                                    </span>
                                @else
                                    <form action="{{ route('pantas.milestone.selesai', $ms->id_ms) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-pantas btn-sm py-0 px-2" style="font-size: 0.72rem;">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Laporan Distribusi Bansos & Arsip Serah Terima -->
    <div class="col-lg-6">
        <div class="widget-card mb-4">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Laporan Distribusi Bansos Keluarga</h6>
                <span class="badge badge-netral">{{ $distribusi_bansos->count() }} Paket</span>
            </div>
            <div class="widget-body table-responsive">
                <table class="table table-pantas table-bordered mb-0 searchable-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Penerima</th>
                            <th>Jenis & Detail</th>
                            <th>Nilai</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distribusi_bansos as $db)
                        <tr>
                            <td>{{ $db->tgl_salur_bansos }}</td>
                            <td>
                                <div class="fw-bold">{{ $db->nama_penerima }}</div>
                                <small class="text-muted">{{ $db->rt }}/{{ $db->rw }}</small>
                            </td>
                            <td>
                                <span class="badge badge-netral">{{ $db->jenis_bansos }}</span>
                                <div class="small text-muted">{{ $db->detail_bantuan_bansos }}</div>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($db->nominal_bansos_rp, 0, ',', '.') }}</td>
                            <td>{{ $db->petugas_penyalur }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="widget-card">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Arsip Penyelesaian & Serah Terima Rumah</h6>
                <span class="badge badge-aman">{{ $serah_terima->count() }} Rumah</span>
            </div>
            <div class="widget-body table-responsive">
                <table class="table table-pantas table-bordered mb-0 searchable-table">
                    <thead>
                        <tr>
                            <th>Proyek</th>
                            <th>Kepala Keluarga</th>
                            <th>Tgl Serah Terima</th>
                            <th>Biaya Terserap</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($serah_terima as $st)
                        <tr>
                            <td class="fw-bold">{{ $st->nama_proyek_bedah_rumah }}</td>
                            <td>{{ $st->kepala_keluarga }} ({{ $st->rt }}/{{ $st->rw }})</td>
                            <td><span class="badge badge-aman">{{ $st->tgl_selesai_aktual }}</span></td>
                            <td class="fw-bold">Rp {{ number_format($st->total_biaya_terserap, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada proyek yang selesai serah terima.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection