<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WargaController extends Controller
{
    // 1. Ringkasan & Katalog Kelayakan Warga
    public function index()
    {
        return view('pantas.warga.index', [
            'rekap_klasifikasi' => DB::table('view_rekap_klasifikasi_warga')->get(),
            'katalog_kelayakan' => DB::table('view_katalog_kelayakan_keluarga')->get(),
        ]);
    }

    // 2. Prioritas Bedah Rumah & Bansos Reguler
    public function prioritas()
    {
        return view('pantas.warga.prioritas', [
            'prioritas_bedah_rumah' => DB::table('view_prioritas_bedah_rumah')->get(),
            'penerima_bansos'       => DB::table('view_penerima_bansos_reguler')->get(),
        ]);
    }

    // 3. Verifikasi Donasi & Riwayat Donasi Pribadi
    public function verifikasiDonasi()
    {
        return view('pantas.warga.verifikasi', [
            'belum_verifikasi' => DB::table('view_kontribusi_belum_verifikasi')->get(),
            'riwayat_donasi'   => DB::table('view_riwayat_donasi_pribadi')->get(),
        ]);
    }

    // Aksi Setujui / Verifikasi Donasi
    public function setujuiDonasi($id)
    {
        DB::table('donasi_warga')
            ->where('id_donasi', $id)
            ->update(['status_verifikasi' => 'Terverifikasi']);

        return back()->with('success', 'Donasi ' . $id . ' berhasil diverifikasi.');
    }

    public function input()
    {
        return view('pantas.warga.input', [
            'daftar_warga' => DB::table('warga')->get(),
        ]);
    }

    public function updateDonasi(Request $request, $id_donasi)
    {
        $validated = $request->validate([
            'tgl_donasi'        => 'required|date',
            'jenis_donasi'      => 'required|string|max:50',
            'qty_donasi'        => 'required|integer|min:1',
            'keterangan_donasi' => 'required|string|max:255',
            'nilai_donasi_rp'   => 'required|numeric|min:0',
        ]);

        DB::table('donasi_warga')
            ->where('id_donasi', $id_donasi)
            ->update([
                'tgl_donasi'        => $validated['tgl_donasi'],
                'jenis_donasi'      => $validated['jenis_donasi'],
                'qty_donasi'        => $validated['qty_donasi'],
                'keterangan_donasi' => $validated['keterangan_donasi'],
                'nilai_donasi_rp'   => $validated['nilai_donasi_rp'],
            ]);

        return back()->with('success', "Data donasi {$id_donasi} berhasil diperbarui.");
    }

    public function batalDonasi($id_donasi)
    {
        DB::table('donasi_warga')->where('id_donasi', $id_donasi)->delete();

        return back()->with('success', "Donasi {$id_donasi} berhasil dibatalkan/dihapus.");
    }

    public function storeWarga(Request $request)
    {
        $validated = $request->validate([
            'id_warga'       => 'required|string|max:15|unique:warga,id_warga',
            'nama_lengkap'   => 'required|string|max:100',
            'nik'            => 'nullable|string|max:20',
            'no_hp'          => 'nullable|string|max:20',
            'alamat_lengkap' => 'nullable|string',
            'rt'             => 'required|string|max:10',
            'rw'             => 'required|string|max:10',
        ]);

        DB::table('warga')->insert($validated);

        return back()->with('success', 'Data warga (' . $validated['nama_lengkap'] . ') berhasil ditambahkan.');
    }

    public function storeSurvei(Request $request)
    {
        $validated = $request->validate([
            'id_survei'                   => 'required|string|max:15|unique:survei_kelayakan,id_survei',
            'tgl_survei'                  => 'required|date',
            'id_warga'                    => 'required|string|max:15',
            'jumlah_anggota_keluarga'     => 'required|integer|min:1',
            'pendapatan_bulanan_rp'       => 'required|numeric|min:0',
            'batas_miskin_rw_rp'          => 'required|numeric|min:0',
            'kerentanan_keluarga'         => 'nullable|string|max:100',
            'luas_bangunan_m2'            => 'required|numeric|min:1',
            'tinggi_plafon_m'             => 'required|numeric|min:1',
            'kondisi_struktur'            => 'required|string|max:50',
            'lokasi_aman_bencana'         => 'required|string|max:10',
            'akses_sanitasi_mck'          => 'required|string|max:10',
            'akses_air_bersih'            => 'required|string|max:10',
            'rasio_cahaya_ventilasi_layak' => 'required|string|max:10',
            'status_kelayakan_hunian'     => 'required|string|max:50',
            'status_kemampuan_ekonomi'    => 'required|string|max:50',
            'keputusan_sistem'            => 'required|string|max:50',
        ]);

        DB::table('survei_kelayakan')->insert($validated);

        return back()->with('success', 'Hasil survei (' . $validated['id_survei'] . ') berhasil disimpan.');
    }
}
