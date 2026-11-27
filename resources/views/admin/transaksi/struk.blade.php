<div class="container-fluid pt-2">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card struk-card">
                <div class="card-body p-4">
                    <!-- Header Struk -->
                    <div class="text-center mb-4">
                        <h3 class="mb-0"><i class="fas fa-store me-2"></i>KASIR APP</h3>
                        <p class="text-muted small mb-1">Toko Kasir Modern</p>
                        <p class="text-muted small mb-3">Jl. Contoh No. 123, Kota | Telp: 08123456789</p>
                        <hr class="my-2">
                    </div>

                    <!-- Info Transaksi -->
                    <div class="row mb-3">
                        <div class="col-6"><strong>No. Struk</strong></div>
                        <div class="col-6 text-end">{{ $transaksi->kode_transaksi }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6"><strong>Tanggal</strong></div>
                        <div class="col-6 text-end">{{ $transaksi->tanggal }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6"><strong>Kasir</strong></div>
                        <div class="col-6 text-end">{{ $transaksi->user->name ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6"><strong>Status</strong></div>
                        <div class="col-6 text-end">
                            <span class="badge badge-success">Selesai</span>
                        </div>
                    </div>
                    <hr class="my-2">

                    <!-- Daftar Item -->
                    <table class="table table-sm mb-3">
                        <thead>
                            <tr>
                                <th style="width: 40%">Produk</th>
                                <th style="width: 20%" class="text-center">Qty</th>
                                <th style="width: 20%" class="text-end">Harga</th>
                                <th style="width: 20%" class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->detail as $item)
                            <tr>
                                <td>{{ $item->produk->name ?? '-' }}</td>
                                <td class="text-center">{{ $item->qty }}</td>
                                <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Total -->
                    <div class="row mb-4">
                        <div class="col-8"><strong>Total</strong></div>
                        <div class="col-4 text-end"><strong>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</strong></div>
                    </div>
                    <hr class="my-2">

                    <!-- Footer -->
                    <div class="text-center">
                        <p class="small text-muted mb-0">Terima kasih telah berbelanja!</p>
                        <p class="small text-muted">Struk komputer, tidak dikenakan meterai.</p>
                    </div>
                </div>
            </div>

            <!-- Tombol Cetak -->
            <div class="text-center mt-3">
                <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print me-2"></i>Cetak Struk</button>
                <a href="/admin/transaksi" class="btn btn-outline ms-2"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
            </div>
        </div>
    </div>
</div>

<style>
    .struk-card {
        max-width: 320px;
        border: 2px solid #168f3f;
        border-radius: 0;
    }
    .struk-card .card-body {
        background: #ffffff;
    }
    @media print {
        .struk-card {
            max-width: 320px;
            border: none;
            box-shadow: none;
        }
        .btn, .d-print-none {
            display: none !important;
        }
        body {
            background: #ffffff !important;
        }
    }
</style>