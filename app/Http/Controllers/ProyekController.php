<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyekController extends Controller
{
    // Halaman Utama Modul Proyek, Patungan, Milestone & Bansos (Wicak)
    public function index()
    {
        $progres_patungan  = DB::table('view_progres_patungan_bedah_rumah')->get();
        $komposisi_donasi  = DB::table('view_rincian_kontribusi_per_jenis')->get();
        $kekurangan_rab    = DB::table('view_kekurangan_kebutuhan_rab')->get();
        $distribusi_bansos = DB::table('view_distribusi_bansos_keluarga')->get();
        $progres_fisik     = DB::table('view_progres_fisik_dan_keterlambatan')->get();
        $serah_terima      = DB::table('view_laporan_serah_terima_rumah')->get();
        $kecepatan_dana    = DB::table('view_kecepatan_pendanaan_harian')->get();
        $kinerja_tukang    = DB::table('view_evaluasi_kinerja_tukang_dan_deadline')->get();

        // Daftar detail tahapan milestone untuk tombol update status cepat
        $daftar_milestone = DB::table('milestone_renovasi as m')
            ->join('proyek_bedah_rumah as p', 'm.id_proyek', '=', 'p.id_proyek')
            ->select('m.*', 'p.nama_proyek_bedah_rumah')
            ->orderBy('m.id_proyek')
            ->orderBy('m.tgl_target_ms')
            ->get();

        // Data master untuk dropdown form input
        $daftar_survei_layak = DB::table('survei_kelayakan as s')
            ->join('warga as w', 's.id_warga', '=', 'w.id_warga')
            ->where('s.keputusan_sistem', 'BEDAH RUMAH & BANSOS')
            ->select('s.id_survei', 'w.nama_lengkap', 'w.rt', 'w.rw')
            ->get();

        $daftar_tukang  = DB::table('tukang')->get();
        $daftar_warga   = DB::table('warga')->get();
        $daftar_proyek  = DB::table('proyek_bedah_rumah')->get();

        $daftar_penerima_bansos = DB::table('warga as w')
            ->join('survei_kelayakan as s', 'w.id_warga', '=', 's.id_warga')
            ->whereIn('s.keputusan_sistem', ['BEDAH RUMAH & BANSOS', 'BANSOS REGULER SAJA'])
            ->select('w.id_warga', 'w.nama_lengkap', 'w.rt', 'w.rw', 's.keputusan_sistem')
            ->get();

        return view('pantas.proyek', compact(
            'progres_patungan', 'komposisi_donasi', 'kekurangan_rab', 'distribusi_bansos',
            'progres_fisik', 'serah_terima', 'kecepatan_dana', 'kinerja_tukang',
            'daftar_milestone', 'daftar_survei_layak', 'daftar_tukang',
            'daftar_warga', 'daftar_proyek', 'daftar_penerima_bansos'
        ));
    }

    // 1. Tambah Proyek Bedah Rumah Baru (Fitur #5)
    public function storeProyek(Request $request)
    {
        DB::table('proyek_bedah_rumah')->insert([
            'id_proyek'               => $request->id_proyek,
            'id_survei'               => $request->id_survei,
            'id_tukang'               => $request->id_tukang,
            'nama_proyek_bedah_rumah' => $request->nama_proyek_bedah_rumah,
            'tgl_mulai_proyek'        => $request->tgl_mulai_proyek,
            'tgl_target_selesai'      => $request->tgl_target_selesai,
            'tgl_selesai_aktual'      => null,
            'status_proyek'           => $request->status_proyek,
        ]);

        return redirect()->back()->with('sukses', 'Proyek bedah rumah baru berhasil ditambahkan!');
    }

    // 2. Tandai Proyek Selesai Serah Terima (Fitur #17)
    public function selesaiProyek($id)
    {
        DB::table('proyek_bedah_rumah')
            ->where('id_proyek', $id)
            ->update([
                'status_proyek'      => 'Selesai Serah Terima',
                'tgl_selesai_aktual' => now()->toDateString(),
            ]);

        return redirect()->back()->with('sukses', "Proyek {$id} berhasil diselesaikan dan masuk ke arsip serah terima!");
    }

    // 3. Catat Donasi Warga Baru (Fitur #6)
    public function storeDonasi(Request $request)
    {
        DB::table('donasi_warga')->insert([
            'id_donasi'         => $request->id_donasi,
            'tgl_donasi'        => $request->tgl_donasi,
            'id_warga_donatur'  => $request->id_warga_donatur,
            'id_proyek'         => $request->id_proyek ?: null,
            'jenis_donasi'      => $request->jenis_donasi,
            'keterangan_donasi' => $request->keterangan_donasi,
            'qty_donasi'        => $request->qty_donasi,
            'nilai_donasi_rp'   => $request->nilai_donasi_rp,
            'status_verifikasi' => 'Menunggu Verifikasi',
        ]);

        return redirect()->back()->with('sukses', 'Donasi warga berhasil dicatat dengan status Menunggu Verifikasi!');
    }

    // 4. Tambah Tahapan Milestone Fisik (Fitur #15)
    public function storeMilestone(Request $request)
    {
        DB::table('milestone_renovasi')->insert([
            'id_ms'           => $request->id_ms,
            'id_proyek'       => $request->id_proyek,
            'nama_tahapan_ms' => $request->nama_tahapan_ms,
            'bobot_persen_ms' => $request->bobot_persen_ms,
            'tgl_target_ms'   => $request->tgl_target_ms,
            'tgl_selesai_ms'  => null,
            'status_ms'       => 'Belum Mulai',
        ]);

        return redirect()->back()->with('sukses', 'Tahapan milestone fisik berhasil ditambahkan!');
    }

    // 5. Update Status Milestone Menjadi Selesai (Fitur #15 & #21)
    public function selesaiMilestone($id)
    {
        DB::table('milestone_renovasi')
            ->where('id_ms', $id)
            ->update([
                'status_ms'      => 'Selesai',
                'tgl_selesai_ms' => now()->toDateString(),
            ]);

        return redirect()->back()->with('sukses', "Tahapan {$id} ditandai Selesai!");
    }

    // 6. Catat Penyaluran Bansos Keluarga (Fitur #10)
    public function storeBansos(Request $request)
    {
        DB::table('penyaluran_bansos')->insert([
            'id_bansos'             => $request->id_bansos,
            'id_warga_penerima'     => $request->id_warga_penerima,
            'tgl_salur_bansos'      => $request->tgl_salur_bansos,
            'jenis_bansos'          => $request->jenis_bansos,
            'detail_bantuan_bansos' => $request->detail_bantuan_bansos,
            'nominal_bansos_rp'     => $request->nominal_bansos_rp,
            'petugas_penyalur'      => $request->petugas_penyalur,
        ]);

        return redirect()->back()->with('sukses', 'Penyaluran bansos keluarga berhasil dicatat!');
    }
}