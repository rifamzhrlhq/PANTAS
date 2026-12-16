<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeuanganController extends Controller
{
    public function index()
    {
        return view('pantas.keuangan.index', [
            'rekap_global'      => DB::table('view_rekap_keuangan_global_rw')->first(),
            'kesenjangan_dana'  => DB::table('view_kesenjangan_dana_vs_fisik')->get(),
            'kas_proyek'        => DB::table('view_laporan_kas_transparan')->get(),
            'audit_pecah_nota'  => DB::table('view_audit_pecah_nota_dan_beban_bersih')->get(),
            'audit_rab'         => DB::table('view_audit_rab_dan_harga_satuan')->get(),
            'pemerataan'        => DB::table('view_pemerataan_bantuan_wilayah')->get(),
        ]);
    }

    public function kasNota()
    {
        return view('pantas.keuangan.kas-nota', [
            'kas_proyek'   => DB::table('view_laporan_kas_transparan')->get(),
            'rincian_nota' => DB::table('view_rincian_nota_dan_mitra_toko')->get(),
        ]);
    }

    public function audit()
    {
        return view('pantas.keuangan.audit', [
            'audit_pecah_nota' => DB::table('view_audit_pecah_nota_dan_beban_bersih')->get(),
            'audit_rab'        => DB::table('view_audit_rab_dan_harga_satuan')->get(),
        ]);
    }

    public function efisiensi()
    {
        return view('pantas.keuangan.efisiensi', [
            'efisiensi_m2' => DB::table('view_indeks_efisiensi_renovasi_m2')->get(),
            'pemerataan'   => DB::table('view_pemerataan_bantuan_wilayah')->get(),
        ]);
    }

    public function transaksi()
    {
        return view('pantas.keuangan.transaksi', [
            'proyek_list' => DB::table('proyek_bedah_rumah')->get(),
            'toko_list'   => DB::table('toko_mitra')->get(),
            'rab_list'    => DB::table('item_kebutuhan_rab')->get(),
        ]);
    }

    public function storeRab(Request $request)
    {
        $validated = $request->validate([
            'kode_rab'         => 'required|string|max:15|unique:item_kebutuhan_rab,kode_rab',
            'id_proyek'        => 'required|string|max:15',
            'kategori_rab'     => 'required|string|max:80',
            'nama_item_rab'    => 'required|string|max:150',
            'satuan_rab'       => 'required|string|max:30',
            'qty_rab'          => 'required|integer|min:1',
            'harga_satuan_rab' => 'required|numeric|min:0',
        ]);

        DB::table('item_kebutuhan_rab')->insert([
            'kode_rab'         => $validated['kode_rab'],
            'id_proyek'        => $validated['id_proyek'],
            'kategori_rab'     => $validated['kategori_rab'],
            'nama_item_rab'    => $validated['nama_item_rab'],
            'satuan_rab'       => $validated['satuan_rab'],
            'qty_rab'          => $validated['qty_rab'],
            'harga_satuan_rab' => $validated['harga_satuan_rab'],
        ]);

        return back()->with('success', 'Item kebutuhan RAB (' . $validated['kode_rab'] . ') berhasil ditambahkan.');
    }

    public function storeNota(Request $request)
    {
        $validated = $request->validate([
            'no_nota'           => 'required|string|max:20',
            'tgl_belanja'       => 'required|date',
            'id_proyek'         => 'required|string|max:15',
            'id_toko'           => 'required|string|max:15',
            'kode_rab'          => 'required|string|max:15',
            'qty_belanja'       => 'required|integer|min:1',
            'harga_satuan_riil' => 'required|numeric|min:0',
        ]);

        $subtotal = $validated['qty_belanja'] * $validated['harga_satuan_riil'];

        DB::transaction(function () use ($validated, $subtotal) {
            $exists = DB::table('nota_belanja')->where('no_nota', $validated['no_nota'])->exists();
            if (!$exists) {
                DB::table('nota_belanja')->insert([
                    'no_nota'     => $validated['no_nota'],
                    'id_proyek'   => $validated['id_proyek'],
                    'id_toko'     => $validated['id_toko'],
                    'tgl_belanja' => $validated['tgl_belanja'],
                ]);
            }

            $detailExists = DB::table('detail_belanja')
                ->where('no_nota', $validated['no_nota'])
                ->where('kode_rab', $validated['kode_rab'])
                ->first();

            if ($detailExists) {
                $newQty      = $detailExists->qty_belanja + $validated['qty_belanja'];
                $newSubtotal = $detailExists->subtotal_belanja_rp + $subtotal;

                DB::table('detail_belanja')
                    ->where('no_nota', $validated['no_nota'])
                    ->where('kode_rab', $validated['kode_rab'])
                    ->update([
                        'qty_belanja'         => $newQty,
                        'harga_satuan_riil'   => $validated['harga_satuan_riil'],
                        'subtotal_belanja_rp' => $newSubtotal,
                    ]);
            } else {
                DB::table('detail_belanja')->insert([
                    'no_nota'             => $validated['no_nota'],
                    'kode_rab'            => $validated['kode_rab'],
                    'qty_belanja'         => $validated['qty_belanja'],
                    'harga_satuan_riil'   => $validated['harga_satuan_riil'],
                    'subtotal_belanja_rp' => $subtotal,
                ]);
            }
        });

        return back()->with('success', 'Transaksi Nota (' . $validated['no_nota'] . ') berhasil dicatat.');
    }
}