<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeuanganController extends Controller
{
    // 1. Halaman Dashboard Keuangan, Audit Nota & Pemerataan Wilayah
    public function index()
    {
        $kas_proyek      = DB::table('view_laporan_kas_transparan')->get();
        $rincian_nota    = DB::table('view_rincian_nota_dan_mitra_toko')->get();
        $audit_rab       = DB::table('view_audit_rab_dan_harga_satuan')->get();
        $rekap_global    = DB::table('view_rekap_keuangan_global_rw')->first();
        $kesenjangan     = DB::table('view_kesenjangan_dana_vs_fisik')->get();
        $efisiensi_m2    = DB::table('view_indeks_efisiensi_renovasi_m2')->get();
        $pemerataan_rw   = DB::table('view_pemerataan_bantuan_wilayah')->get();
        $pecah_nota      = DB::table('view_audit_pecah_nota_dan_beban_bersih')->get();

        // Data master untuk dropdown form input
        $daftar_proyek   = DB::table('proyek_bedah_rumah')->get();
        $daftar_toko     = DB::table('toko_mitra')->get();
        $daftar_rab      = DB::table('item_kebutuhan_rab')->get();

        return view('pantas.keuangan', compact(
            'kas_proyek', 'rincian_nota', 'audit_rab', 'rekap_global',
            'kesenjangan', 'efisiensi_m2', 'pemerataan_rw', 'pecah_nota',
            'daftar_proyek', 'daftar_toko', 'daftar_rab'
        ));
    }

    // 2. Simpan Item RAB Baru
    public function storeRab(Request $request)
    {
        DB::table('item_kebutuhan_rab')->insert([
            'kode_rab'         => $request->kode_rab,
            'id_proyek'        => $request->id_proyek,
            'kategori_rab'     => $request->kategori_rab,
            'nama_item_rab'    => $request->nama_item_rab,
            'satuan_rab'       => $request->satuan_rab,
            'qty_rab'          => $request->qty_rab,
            'harga_satuan_rab' => $request->harga_satuan_rab,
        ]);

        return redirect()->back()->with('sukses', 'Item RAB berhasil ditambahkan!');
    }

    // 3. Simpan Nota Belanja & Detail Item Sekaligus
    public function storeNota(Request $request)
    {
        $subtotal = $request->qty_belanja * $request->harga_satuan_riil;

        DB::table('nota_belanja')->insert([
            'no_nota'     => $request->no_nota,
            'id_proyek'   => $request->id_proyek,
            'id_toko'     => $request->id_toko,
            'tgl_belanja' => $request->tgl_belanja,
        ]);

        DB::table('detail_belanja')->insert([
            'no_nota'             => $request->no_nota,
            'kode_rab'            => $request->kode_rab,
            'qty_belanja'         => $request->qty_belanja,
            'harga_satuan_riil'   => $request->harga_satuan_riil,
            'subtotal_belanja_rp' => $subtotal,
        ]);

        return redirect()->back()->with('sukses', 'Nota belanja & rincian item berhasil dicatat!');
    }
}