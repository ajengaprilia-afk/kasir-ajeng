<div class="container-fluid pt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="page-header">
                <h2><i class="fas fa-shopping-cart me-2"></i>Detail Transaksi</h2>
                <p>Kode: <strong>{{ $transaksi->kode_transaksi }}</strong></p>
            </div>

            <a href="/admin/transaksi" class="btn btn-outline mb-3"><i class="fas fa-arrow-left me-2"></i>Kembali</a>

            @if(session()->has('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
            @endif
            @if(session()->has('error'))
                <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>{{ session('error') }}</div>
            @endif

            <div class="card table-card mb-3">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informasi Transaksi</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3"><strong>Kode</strong>: {{ $transaksi->kode_transaksi }}</div>
                        <div class="col-md-3"><strong>Tanggal</strong>: {{ $transaksi->tanggal }}</div>
                        <div class="col-md-3"><strong>Kasir</strong>: {{ $transaksi->user->name ?? '-' }}</div>
                        <div class="col-md-3"><strong>Total</strong>: Rp {{ number_format($transaksi->total, 0, ',', '.') }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3">
                            @php
                                $badge = 'warning';
                                if ($transaksi->status == 'sudah_bayar') { $badge = 'info'; }
                                if ($transaksi->status == 'selesai') { $badge = 'success'; }
                            @endphp
                            <strong>Status</strong>: <span class="badge badge-{{ $badge }}">{{ ucfirst($transaksi->status) }}</span>
                        </div>
                    </div>
                    @if($transaksi->status == 'selesai')
                    <div class="alert alert-info mt-3"><i class="fas fa-info-circle me-2"></i>Transaksi sudah selesai, tidak dapat ditambah detail.</div>
                    @else
                    <div class="card mt-3">
                        <div class="card-header bg-white">
                            <h6 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Detail Produk</h6>
                        </div>
                        <div class="card-body">
                            <form action="/admin/transaksi/detail/tambah" method="POST">
                                @csrf
                                <input type="hidden" name="transaksi_id" value="{{ $transaksi->id }}">

                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label><b>Produk</b></label>
                                        <select class="form-control" name="produk_id">
                                            @foreach ($produk as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }} (Stok: {{ $item->stock }}) - Rp {{ number_format($item->price, 0, ',', '.') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label><b>Qty</b></label>
                                        <input type="number" class="form-control" name="qty" placeholder="Qty" min="1" value="1">
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary w-100">Tambah</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card table-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Detail Produk</h5>
                </div>
                <div class="card-body p-0">
                    @if($transaksi->detail->isEmpty())
                    <div class="empty-state p-4">
                        <i class="fas fa-box-open"></i>
                        <p>Belum ada detail transaksi.</p>
                    </div>
                    @else
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi->detail as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $item->produk->name ?? '-' }}</strong></td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                <td>
                                    @if($transaksi->status != 'selesai')
                                    <a href="/admin/transaksi/detail/hapus/{{ $item->id }}" class="btn btn-outline btn-sm text-danger" onclick="return confirm('Yakin ingin hapus detail ini?')"><i class="fas fa-trash"></i></a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            @if($transaksi->status != 'selesai')
                            <tr>
                                <td colspan="5" class="text-end"><strong>Total Transaksi</strong></td>
                                <td><strong>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</strong></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>

            @if($transaksi->status != 'selesai' && $transaksi->detail->isNotEmpty())
            <form action="/admin/transaksi/selesai/{{ $transaksi->id }}" method="POST" style="display:inline;" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Yakin ingin menyelesaikan transaksi ini?')"><i class="fas fa-check me-2"></i>Selesaikan Transaksi</button>
            </form>
            @endif

            @if($transaksi->status == 'selesai')
            <div class="mt-3">
                <a href="/admin/transaksi/{{ $transaksi->id }}/struk" class="btn btn-primary"><i class="fas fa-receipt me-2"></i>Cetak Struk</a>
            </div>
            @endif
        </div>
    </div>
</div>