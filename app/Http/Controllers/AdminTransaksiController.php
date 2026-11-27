<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Product;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminTransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $today = now()->format('Y-m-d');

        if ($user->role === 'admin') {
            $transaksi = Transaksi::with('user')->latest()->get();
            $stats = [
                'harian' => Transaksi::whereDate('tanggal', $today)->count(),
                'total_transaksi' => Transaksi::count(),
                'penjualan_harian' => Transaksi::whereDate('tanggal', $today)->sum('total'),
                'penjualan_total' => Transaksi::sum('total'),
            ];
        } else {
            $transaksi = Transaksi::with('user')->where('user_id', $user->id)->latest()->get();
            $stats = [
                'harian' => Transaksi::whereDate('tanggal', $today)->where('user_id', $user->id)->count(),
                'total_transaksi' => Transaksi::where('user_id', $user->id)->count(),
                'penjualan_harian' => Transaksi::whereDate('tanggal', $today)->where('user_id', $user->id)->sum('total'),
                'penjualan_total' => Transaksi::where('user_id', $user->id)->sum('total'),
            ];
        }

        $data = [
            'transaksi' => $transaksi,
            'stats' => $stats,
            'content' => 'admin.transaksi.index',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Show the form for creating a new resource (POS UI).
     */
    public function create()
    {
        $produk = Product::with('category')->where('stock', '>', 0)->orderBy('name')->get();

        $produkData = $produk->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'price' => (int) $item->price,
                'stock' => (int) $item->stock,
                'image' => $item->image ? asset('storage/' . $item->image) : null,
                'category_id' => $item->category_id,
                'category' => $item->category?->name,
            ];
        })->values();

        $data = [
            'produk' => $produkData,
            'kategori' => \App\Models\Category::orderBy('name')->get(),
            'content' => 'admin.transaksi.create',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Cari produk untuk POS (AJAX).
     */
    public function cariProduk(Request $request)
    {
        $q = $request->query('q', '');
        $produk = Product::where('name', 'like', '%' . $q . '%')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->limit(12)
            ->get(['id', 'name', 'price', 'stock', 'image', 'category_id']);

        return response()->json($produk);
    }

    /**
     * Store a newly created resource in storage (POS checkout).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_transaksi' => 'required|string|max:100|unique:transaksi,kode_transaksi',
            'tanggal' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'bayar' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($data, $request) {
            $transaksiData = [
                'kode_transaksi' => $data['kode_transaksi'],
                'tanggal' => $data['tanggal'],
                'total' => 0,
                'status' => 'selesai',
                'user_id' => Auth::id(),
            ];

            $transaksi = Transaksi::create($transaksiData);

            $total = 0;
            foreach ($data['items'] as $item) {
                $produk = Product::findOrFail($item['produk_id']);
                if ($produk->stock < $item['qty']) {
                    throw new \Exception('Stok produk "' . $produk->name . '" tidak mencukupi (tersisa: ' . $produk->stock . ')');
                }

                $harga = $produk->price;
                $subtotal = $harga * $item['qty'];

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $produk->id,
                    'qty' => $item['qty'],
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
                $produk->decrement('stock', $item['qty']);
            }

            $transaksi->update(['total' => $total]);
        });

        return redirect('/admin/transaksi')
            ->with('success', 'Transaksi Berhasil Disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = Transaksi::with('detail.produk', 'user')->findOrFail($id);
        $produk = Product::where('stock', '>', 0)->get();

        $data = [
            'transaksi' => $transaksi,
            'produk' => $produk,
            'content' => 'admin.transaksi.show',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Tambah detail transaksi.
     */
    public function tambahDetail(Request $request)
    {
        $data = $request->validate([
            'transaksi_id' => 'required|exists:transaksi,id',
            'produk_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $transaksi = Transaksi::findOrFail($data['transaksi_id']);
        $produk = Product::findOrFail($data['produk_id']);

        if ($produk->stock < $data['qty']) {
            return back()->with('error', 'Stok produk "' . $produk->name . '" tidak mencukupi (tersisa: ' . $produk->stock . ')!!');
        }

        $harga = $produk->price;
        $subtotal = $harga * $data['qty'];

        DetailTransaksi::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'qty' => $data['qty'],
            'harga' => $harga,
            'subtotal' => $subtotal,
        ]);

        $transaksi->increment('total', $subtotal);
        $produk->decrement('stock', $data['qty']);

        return redirect('/admin/transaksi/' . $transaksi->id)
            ->with('success', 'Detail Produk Telah ditambahkan!!');
    }

    /**
     * Hapus detail transaksi.
     */
    public function hapusDetail(string $id)
    {
        $detail = DetailTransaksi::with('transaksi', 'produk')->findOrFail($id);
        $transaksiId = $detail->transaksi_id;

        $detail->produk->increment('stock', $detail->qty);

        $transaksi = $detail->transaksi;
        $transaksi->decrement('total', $detail->subtotal);

        $detail->delete();

        return redirect('/admin/transaksi/' . $transaksiId)
            ->with('success', 'Detail Produk Telah dihapus!!');
    }

    /**
     * Selesaikan transaksi.
     */
    public function selesai(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['status' => 'selesai']);

        return redirect('/admin/transaksi')
            ->with('success', 'Transaksi Telah diselesaikan!!');
    }

    /**
     * Cetak struk transaksi.
     */
    public function struk(string $id)
    {
        $transaksi = Transaksi::with('detail.produk', 'user')->findOrFail($id);

        $data = [
            'transaksi' => $transaksi,
            'content' => 'admin.transaksi.struk',
        ];
        return view('admin.layouts.wrapper', $data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = Transaksi::with('detail')->findOrFail($id);

        // Kembalikan stok produk sebelum detail dihapus (karena cascade delete)
        foreach ($transaksi->detail as $detail) {
            $detail->produk->increment('stock', $detail->qty);
        }

        $transaksi->delete();

        return redirect('/admin/transaksi')->with('success', 'Data Transaksi Telah dihapus!!');
    }
}