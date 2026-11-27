<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->query('dari') ?: now()->startOfMonth()->format('Y-m-d');
        $sampai = $request->query('sampai') ?: now()->format('Y-m-d');
        $kasirId = $request->query('kasir');

        $error = null;
        $validator = \Illuminate\Support\Facades\Validator::make($request->query(), [
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'kasir' => 'nullable|integer|exists:users,id',
        ], [
            'dari.date' => 'Format tanggal awal tidak valid.',
            'sampai.date' => 'Format tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
            'kasir.integer' => 'Kasir yang dipilih tidak valid.',
            'kasir.exists' => 'Kasir yang dipilih tidak ditemukan.',
        ]);

        if ($validator->fails()) {
            $error = $validator->errors()->first();
            $dari = now()->startOfMonth()->format('Y-m-d');
            $sampai = now()->format('Y-m-d');
            $kasirId = null;
        }

        $transaksi = Transaksi::with(['user', 'detail'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->when($kasirId, fn ($query) => $query->where('user_id', $kasirId))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $totalPenjualan = (int) $transaksi->sum('total');
        $totalItem = (int) $transaksi->sum(fn ($item) => $item->detail->sum('qty'));
        $jumlahTransaksi = $transaksi->count();

        $produkTerlaris = DetailTransaksi::query()
            ->select('produk_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_omzet'))
            ->whereHas('transaksi', function ($query) use ($dari, $sampai, $kasirId) {
                $query->whereBetween('tanggal', [$dari, $sampai])
                    ->when($kasirId, fn ($q) => $q->where('user_id', $kasirId));
            })
            ->with('produk')
            ->groupBy('produk_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $data = [
            'content' => 'admin.laporan.index',
            'transaksi' => $transaksi,
            'produkTerlaris' => $produkTerlaris,
            'kasirList' => User::orderBy('name')->get(),
            'filter' => [
                'dari' => $dari,
                'sampai' => $sampai,
                'kasir' => $kasirId,
            ],
            'error' => $error,
            'stats' => [
                'transaksi' => $jumlahTransaksi,
                'item' => $totalItem,
                'penjualan' => $totalPenjualan,
                'rata_rata' => $jumlahTransaksi > 0 ? (int) round($totalPenjualan / $jumlahTransaksi) : 0,
            ],
        ];

        return view('admin.layouts.wrapper', $data);
    }
}
