<div class="container-fluid pt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="page-header">
                <h2><i class="fas fa-cash-register me-2"></i>Kasir / Transaksi</h2>
                <p>Layani transaksi penjualan pelanggan</p>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <div class="card stats-card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Total Hari Ini</div>
                                    <div class="value">{{ $stats['harian'] ?? 0 }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-calendar-day"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Total Transaksi</div>
                                    <div class="value">{{ $stats['total_transaksi'] ?? 0 }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-shopping-cart"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Penjualan Hari Ini</div>
                                    <div class="value">Rp {{ number_format($stats['penjualan_harian'] ?? 0, 0, ',', '.') }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">Penjualan Total</div>
                                    <div class="value">Rp {{ number_format($stats['penjualan_total'] ?? 0, 0, ',', '.') }}</div>
                                </div>
                                <div class="icon"><i class="fas fa-coins"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="/admin/transaksi/create" class="btn btn-success btn-lg px-4">
                    <i class="fas fa-plus me-2"></i>Buka Kasir / Transaksi Baru
                </a>
                @if(auth()->user()->role === 'admin')
                <a href="/admin/laporan" class="btn btn-outline btn-sm"><i class="fas fa-file-invoice me-1"></i>Laporan</a>
                @endif
            </div>

            @if(session()->has('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
            @endif
            @if(session()->has('error'))
                <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>{{ session('error') }}</div>
            @endif

            <div class="card table-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Daftar Transaksi</h5>
                </div>
                <div class="card-body p-0">
                    @if($transaksi->isEmpty())
                    <div class="empty-state p-4">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Belum ada data transaksi.</p>
                    </div>
                    @else
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Kasir</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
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
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="/admin/transaksi/{{$item->id}}" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> Detail</a>
                                        @if($item->status != 'selesai' && auth()->user()->role === 'admin')
                                        <form action="/admin/transaksi/{{$item->id}}" method="POST" style="display:inline;">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-outline btn-sm text-danger" onclick="return confirm('Yakin ingin menghapus transaksi ini?')"><i class="fas fa-trash"></i></button>
                                        </form>
                                        @endif
                                    </div>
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
</div>