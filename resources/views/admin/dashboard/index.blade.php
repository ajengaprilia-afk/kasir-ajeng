<div class="container-fluid pt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="page-header">
                <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
                <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})</p>
            </div>

            <div class="row">
                @if(auth()->user()->role === 'admin')
                <div class="col-md-3">
                    <div class="card stats-card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Total Kategori</div>
                                    <div class="value">{{ $stats['kategori'] ?? 0 }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-tags"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Total Produk</div>
                                    <div class="value">{{ $stats['produk'] ?? 0 }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-box"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Total Transaksi</div>
                                    <div class="value">{{ $stats['transaksi'] ?? 0 }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-shopping-cart"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Total Penjualan</div>
                                    <div class="value">Rp {{ number_format($stats['penjualan'] ?? 0, 0, ',', '.') }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="col-md-3">
                    <div class="card stats-card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Transaksi Saya</div>
                                    <div class="value">{{ $stats['transaksi'] ?? 0 }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-shopping-cart"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Selesai</div>
                                    <div class="value">{{ $stats['selesai'] ?? 0 }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-check-circle"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Penjualan Saya</div>
                                    <div class="value">Rp {{ number_format($stats['penjualan'] ?? 0, 0, ',', '.') }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Produk Tersedia</div>
                                    <div class="value">{{ $stats['produk'] ?? 0 }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-box"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            @if(auth()->user()->role !== 'admin')
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="card table-card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Transaksi Terbaru</h5>
                        </div>
                        <div class="card-body p-0">
                            @if($latest->isEmpty())
                            <div class="empty-state p-4">
                                <i class="fas fa-inbox"></i>
                                <p>Belum ada transaksi.</p>
                            </div>
                            @else
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($latest as $item)
                                    <tr>
                                        <td><strong>{{ $item->kode_transaksi }}</strong></td>
                                        <td>{{ $item->tanggal }}</td>
                                        <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                        <td>
                                            @php
                                                $badge = 'warning';
                                                if ($item->status == 'sudah_bayar') { $badge = 'info'; }
                                                if ($item->status == 'selesai') { $badge = 'success'; }
                                            @endphp
                                            <span class="badge badge-{{ $badge }}">{{ ucfirst($item->status) }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>