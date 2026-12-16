<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyekController extends Controller
{
    public function index()
    {
        return view('pantas.proyek.index', [
            'progres_patungan'  => DB::table('view_progres_patungan_bedah_rumah')->get(),
            'progres_fisik'     => DB::table('view_progres_fisik_dan_keterlambatan')->get(),
            'serah_terima'      => DB::table('view_laporan_serah_terima_rumah')->get(),
            'distribusi_bansos' => DB::table('view_distribusi_bansos_keluarga')->get(),
        ]);
    }

    public function patungan()
    {
        return view('pantas.proyek.patungan', [
            'progres_patungan' => DB::table('view_progres_patungan_bedah_rumah')->get(),
            'kecepatan_dana'   => DB::table('view_kecepatan_pendanaan_harian')->get(),
            'komposisi_donasi' => DB::table('view_rincian_kontribusi_per_jenis')->get(),
        ]);
    }

    public function materialTukang()
    {
        return view('pantas.proyek.material-tukang', [
            'kekurangan_rab' => DB::table('view_kekurangan_kebutuhan_rab')->get(),
            'kinerja_tukang' => DB::table('view_evaluasi_kinerja_tukang_dan_deadline')->get(),
        ]);
    }

    public function fisikBansos()
    {
        $daftar_milestone = DB::table('milestone_renovasi as m')
            ->join('proyek_bedah_rumah as p', 'm.id_proyek', '=', 'p.id_proyek')
            ->select('m.*', 'p.nama_proyek_bedah_rumah')
            ->orderBy('m.id_proyek', 'asc')
            ->orderBy('m.tgl_target_ms', 'asc')
            ->get();

        return view('pantas.proyek.fisik-bansos', [
            'daftar_milestone'  => $daftar_milestone,
            'distribusi_bansos' => DB::table('view_distribusi_bansos_keluarga')->get(),
            'serah_terima'      => DB::table('view_laporan_serah_terima_rumah')->get(),
        ]);
    }

    public function input()
    {
        return view('pantas.proyek.input', [
            'daftar_survei_layak' => DB::table('survei_kelayakan as s')
                ->join('warga as w', 's.id_warga', '=', 'w.id_warga')
                ->where('s.keputusan_sistem', 'BEDAH RUMAH & BANSOS')
                ->select('s.id_survei', 'w.nama_lengkap', 'w.rt', 'w.rw')
                ->get(),
            'daftar_tukang' => DB::table('tukang')->get(),
            'daftar_warga'  => DB::table('warga')->get(),
            'daftar_proyek' => DB::table('proyek_bedah_rumah')->get(),
            'daftar_penerima_bansos' => DB::table('warga as w')
                ->join('survei_kelayakan as s', 'w.id_warga', '=', 's.id_warga')
                ->whereIn('s.keputusan_sistem', ['BEDAH RUMAH & BANSOS', 'BANSOS REGULER SAJA'])
                ->select('w.id_warga', 'w.nama_lengkap', 'w.rt', 'w.rw', 's.keputusan_sistem')
                ->get(),
        ]);
    }

    // 1. Simpan Proyek Bedah Rumah Baru
    public function storeProyek(Request $request)
    {
        $validated = $request->validate([
            'id_proyek'               => 'required|string|max:15|unique:proyek_bedah_rumah,id_proyek',
            'id_survei'               => 'required|string|max:15',
            'id_tukang'               => 'required|string|max:15',
            'nama_proyek_bedah_rumah' => 'required|string|max:150',
            'tgl_mulai_proyek'        => 'required|date',
            'tgl_target_selesai'      => 'required|date',
            'status_proyek'           => 'required|string|max:50',
        ]);

        DB::table('proyek_bedah_rumah')->insert([
            'id_proyek'               => $validated['id_proyek'],
            'id_survei'               => $validated['id_survei'],
            'id_tukang'               => $validated['id_tukang'],
            'nama_proyek_bedah_rumah' => $validated['nama_proyek_bedah_rumah'],
            'tgl_mulai_proyek'        => $validated['tgl_mulai_proyek'],
            'tgl_target_selesai'      => $validated['tgl_target_selesai'],
            'tgl_selesai_aktual'      => null,
            'status_proyek'           => $validated['status_proyek'],
        ]);

        return back()->with('success', 'Proyek bedah rumah (' . $validated['id_proyek'] . ') berhasil ditambahkan.');
    }

    // 2. Tandai Proyek Selesai (Serah Terima)
    public function selesaiProyek($id)
    {
        DB::table('proyek_bedah_rumah')
            ->where('id_proyek', $id)
            ->update([
                'status_proyek'      => 'Selesai',
                'tgl_selesai_aktual' => now()->toDateString(),
            ]);

        return back()->with('success', 'Proyek ' . $id . ' berhasil ditandai selesai dan masuk laporan serah terima.');
    }

    // 3. Simpan Donasi / Patungan Warga
    public function storeDonasi(Request $request)
    {
        $validated = $request->validate([
            'id_donasi'         => 'required|string|max:15|unique:donasi_warga,id_donasi',
            'tgl_donasi'        => 'required|date',
            'id_warga_donatur'  => 'required|string|max:15',
            'id_proyek'         => 'nullable|string|max:15',
            'jenis_donasi'      => 'required|string|max:50',
            'keterangan_donasi' => 'required|string|max:150',
            'qty_donasi'        => 'required|integer|min:1',
            'nilai_donasi_rp'   => 'required|numeric|min:0',
        ]);

        DB::table('donasi_warga')->insert([
            'id_donasi'         => $validated['id_donasi'],
            'tgl_donasi'        => $validated['tgl_donasi'],
            'id_warga_donatur'  => $validated['id_warga_donatur'],
            'id_proyek'         => $validated['id_proyek'] ?: null,
            'jenis_donasi'      => $validated['jenis_donasi'],
            'keterangan_donasi' => $validated['keterangan_donasi'],
            'qty_donasi'        => $validated['qty_donasi'],
            'nilai_donasi_rp'   => $validated['nilai_donasi_rp'],
            'status_verifikasi' => 'Terverifikasi',
        ]);

        return back()->with('success', 'Donasi warga (' . $validated['id_donasi'] . ') berhasil dicatat.');
    }

    // 4. Simpan Tahapan Milestone Fisik
    public function storeMilestone(Request $request)
    {
        $validated = $request->validate([
            'id_ms'           => 'required|string|max:15|unique:milestone_renovasi,id_ms',
            'id_proyek'       => 'required|string|max:15',
            'nama_tahapan_ms' => 'required|string|max:150',
            'bobot_persen_ms' => 'required|integer|min:1|max:100',
            'tgl_target_ms'   => 'required|date',
        ]);

        DB::table('milestone_renovasi')->insert([
            'id_ms'           => $validated['id_ms'],
            'id_proyek'       => $validated['id_proyek'],
            'nama_tahapan_ms' => $validated['nama_tahapan_ms'],
            'bobot_persen_ms' => $validated['bobot_persen_ms'],
            'tgl_target_ms'   => $validated['tgl_target_ms'],
            'tgl_selesai_ms'  => null,
            'status_ms'       => 'Belum Mulai',
        ]);

        return back()->with('success', 'Tahapan milestone (' . $validated['id_ms'] . ') berhasil ditambahkan.');
    }

    // 5. Tandai Milestone Selesai
    public function selesaiMilestone($id)
    {
        DB::table('milestone_renovasi')
            ->where('id_ms', $id)
            ->update([
                'status_ms'      => 'Selesai',
                'tgl_selesai_ms' => now()->toDateString(),
            ]);

        return back()->with('success', 'Tahapan milestone ' . $id . ' berhasil ditandai selesai.');
    }

    // 6. Simpan Penyaluran Bansos Keluarga
    public function storeBansos(Request $request)
    {
        $validated = $request->validate([
            'id_bansos'             => 'required|string|max:15|unique:penyaluran_bansos,id_bansos',
            'tgl_salur_bansos'      => 'required|date',
            'id_warga_penerima'     => 'required|string|max:15',
            'jenis_bansos'          => 'required|string|max:50',
            'detail_bantuan_bansos' => 'required|string|max:150',
            'nominal_bansos_rp'     => 'required|numeric|min:0',
            'petugas_penyalur'      => 'required|string|max:100',
        ]);

        DB::table('penyaluran_bansos')->insert([
            'id_bansos'             => $validated['id_bansos'],
            'tgl_salur_bansos'      => $validated['tgl_salur_bansos'],
            'id_warga_penerima'     => $validated['id_warga_penerima'],
            'jenis_bansos'          => $validated['jenis_bansos'],
            'detail_bantuan_bansos' => $validated['detail_bantuan_bansos'],
            'nominal_bansos_rp'     => $validated['nominal_bansos_rp'],
            'petugas_penyalur'      => $validated['petugas_penyalur'],
        ]);

        return back()->with('success', 'Penyaluran bansos (' . $validated['id_bansos'] . ') berhasil dicatat.');
    }
}