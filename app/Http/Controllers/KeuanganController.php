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
            'rab_list'    => DB::table('item_kebutuhan_rab')->orderBy('id_proyek')->orderBy('kode_rab')->get(),
        ]);
    }

    public function storeRab(Request $request)
{
    $request->validate([
        'id_proyek'                => 'required|string|max:15',
        'items'                    => 'required|array|min:1',
        'items.*.kategori_rab'     => 'required|string|max:80',
        'items.*.nama_item_rab'    => 'required|string|max:150',
        'items.*.satuan_rab'       => 'required|string|max:30',
        'items.*.qty_rab'          => 'required|integer|min:1',
        'items.*.harga_satuan_rab' => 'required|numeric|min:0',
    ]);

    // Ambil nomor urut terakhir untuk auto-generate kode RAB (RAB-01, RAB-02, dst.)
    $lastCodes = DB::table('item_kebutuhan_rab')->pluck('kode_rab');
    $maxNum = 0;
    foreach ($lastCodes as $code) {
        if (preg_match('/(\d+)$/', $code, $m)) {
            $num = (int) $m[1];
            if ($num > $maxNum) {
                $maxNum = $num;
            }
        }
    }

    $dataInsert = [];
    foreach ($request->items as $item) {
        $maxNum++;
        $autoKode = 'RAB-' . str_pad($maxNum, 2, '0', STR_PAD_LEFT);

        $dataInsert[] = [
            'kode_rab'         => $autoKode,
            'id_proyek'        => $request->id_proyek,
            'kategori_rab'     => $item['kategori_rab'],
            'nama_item_rab'    => $item['nama_item_rab'],
            'satuan_rab'       => $item['satuan_rab'],
            'qty_rab'          => $item['qty_rab'],
            'harga_satuan_rab' => $item['harga_satuan_rab'],
        ];
    }

    DB::table('item_kebutuhan_rab')->insert($dataInsert);

    return back()->with('success', count($dataInsert) . ' barang berhasil ditambahkan ke proyek ' . $request->id_proyek . ' (Kode RAB dibuat otomatis).');
}

public function updateRab(Request $request, $kode_rab)
{
    $validated = $request->validate([
        'kode_rab_baru'    => 'required|string|max:15',
        'kategori_rab'     => 'required|string|max:80',
        'nama_item_rab'    => 'required|string|max:150',
        'satuan_rab'       => 'required|string|max:30',
        'qty_rab'          => 'required|integer|min:1',
        'harga_satuan_rab' => 'required|numeric|min:0',
    ]);

    $kodeBaru = trim($validated['kode_rab_baru']);

    DB::transaction(function () use ($validated, $kode_rab, $kodeBaru) {
        // Jika kode RAB TIDAK berubah -> update biasa
        if ($kodeBaru === $kode_rab) {
            DB::table('item_kebutuhan_rab')
                ->where('kode_rab', $kode_rab)
                ->update([
                    'kategori_rab'     => $validated['kategori_rab'],
                    'nama_item_rab'    => $validated['nama_item_rab'],
                    'satuan_rab'       => $validated['satuan_rab'],
                    'qty_rab'          => $validated['qty_rab'],
                    'harga_satuan_rab' => $validated['harga_satuan_rab'],
                ]);
            return;
        }

        // Cek apakah kode baru SUDAH ADA di tabel (mode GABUNG / MERGE)
        $target = DB::table('item_kebutuhan_rab')->where('kode_rab', $kodeBaru)->first();

        if ($target) {
            // 1. Pindahkan semua transaksi detail_belanja dari kode lama ke kode baru
            $detailsLama = DB::table('detail_belanja')->where('kode_rab', $kode_rab)->get();
            foreach ($detailsLama as $d) {
                $existing = DB::table('detail_belanja')
                    ->where('no_nota', $d->no_nota)
                    ->where('kode_rab', $kodeBaru)
                    ->first();

                if ($existing) {
                    // Jika di nota yang sama sudah ada kode baru, gabungkan qty & subtotal
                    DB::table('detail_belanja')
                        ->where('no_nota', $d->no_nota)
                        ->where('kode_rab', $kodeBaru)
                        ->update([
                            'qty_belanja'         => $existing->qty_belanja + $d->qty_belanja,
                            'subtotal_belanja_rp' => $existing->subtotal_belanja_rp + $d->subtotal_belanja_rp,
                        ]);
                    DB::table('detail_belanja')
                        ->where('no_nota', $d->no_nota)
                        ->where('kode_rab', $kode_rab)
                        ->delete();
                } else {
                    DB::table('detail_belanja')
                        ->where('no_nota', $d->no_nota)
                        ->where('kode_rab', $kode_rab)
                        ->update(['kode_rab' => $kodeBaru]);
                }
            }

            // 2. Tambahkan qty item lama ke item tujuan
            DB::table('item_kebutuhan_rab')
                ->where('kode_rab', $kodeBaru)
                ->update([
                    'qty_rab' => $target->qty_rab + $validated['qty_rab'],
                ]);

            // 3. Hapus item lama
            DB::table('item_kebutuhan_rab')->where('kode_rab', $kode_rab)->delete();
        } else {
            // Jika kode baru BELUM ada -> rename kode RAB secara aman
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            DB::table('item_kebutuhan_rab')
                ->where('kode_rab', $kode_rab)
                ->update([
                    'kode_rab'         => $kodeBaru,
                    'kategori_rab'     => $validated['kategori_rab'],
                    'nama_item_rab'    => $validated['nama_item_rab'],
                    'satuan_rab'       => $validated['satuan_rab'],
                    'qty_rab'          => $validated['qty_rab'],
                    'harga_satuan_rab' => $validated['harga_satuan_rab'],
                ]);

            DB::table('detail_belanja')
                ->where('kode_rab', $kode_rab)
                ->update(['kode_rab' => $kodeBaru]);

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    });

    return back()->with('success', "Item RAB {$kode_rab} berhasil diperbarui" . ($kodeBaru !== $kode_rab ? " & digabung/diubah ke {$kodeBaru}." : '.'));
}

    public function destroyRab($kode_rab)
    {
        DB::table('item_kebutuhan_rab')
            ->where('kode_rab', $kode_rab)
            ->delete();

        return back()->with('success', 'Item RAB (' . $kode_rab . ') berhasil dihapus.');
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