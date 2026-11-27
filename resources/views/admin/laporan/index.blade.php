<style>
    .laporan-filter {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(22, 33, 26, .06);
    }
    .laporan-filter label {
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: #7d8a81;
        margin-bottom: .35rem;
    }
    .laporan-filter .form-control {
        border-radius: 8px;
        border: 1px solid #dfe7e1;
        min-width: 170px;
    }
    .laporan-filter .form-control:focus {
        border-color: #168f3f;
        box-shadow: 0 0 0 3px rgba(22, 143, 63, .12);
    }
    .laporan-stat .value { font-size: 1.6rem; }
    .laporan-stat .label { font-size: .75rem; }

    @media print {
        .main-sidebar,
        .main-header,
        .main-footer,
        .laporan-filter,
        .btn-print,
        .content-header {
            display: none !important;
        }
        .content-wrapper {
            margin-left: 0 !important;
            background: #fff !important;
        }
        .table-card, .stats-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
        .page-header {
            background: #168f3f !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="container-fluid pt-2">
    <div class="page-header">
        <h2><i class="fas fa-chart-line mr-2"></i>Laporan Penjualan</h2>
        <p>Periode <strong>{{ \Carbon\Carbon::parse($filter['dari'])->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($filter['sampai'])->format('d M Y') }}</strong></p>
    </div>

    @if($error)
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle mr-1"></i>{{ $error }}
    </div>
    @endif

    <div class="card laporan-filter mb-3">
        <div class="card-body">
            <form method="GET" action="/admin/laporan">
                <div class="d-flex flex-wrap align-items-end" style="gap: 12px;">
                    <div>
                        <label for="dari">Dari Tanggal</label>
                        <input type="date" id="dari" name="dari" class="form-control" value="{{ $filter['dari'] }}">
                    </div>
                    <div>
                        <label for="sampai">Sampai Tanggal</label>
                        <input type="date" id="sampai" name="sampai" class="form-control" value="{{ $filter['sampai'] }}">
                    </div>
                    <div>
                        <label for="kasir">Kasir</label>
                        <select id="kasir" name="kasir" class="form-control">
                            <option value="">Semua Kasir</option>
                            @foreach($kasirList as $kasir)
                            <option value="{{ $kasir->id }}" {{ (string) $filter['kasir'] === (string) $kasir->id ? 'selected' : '' }}>{{ $kasir->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter mr-1"></i>Tampilkan</button>
                        <a href="/admin/laporan" class="btn btn-outline ml-1">Reset</a>
                    </div>
                    <div class="ml-auto">
                        <button type="button" class="btn btn-outline btn-print" onclick="window.print()"><i class="fas fa-print mr-1"></i>Cetak</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card laporan-stat bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="label">Total Transaksi</div>
                            <div class="value">{{ $stats['transaksi'] }}</div>
                        </div>
                        <div class="icon"><i class="fas fa-receipt"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card laporan-stat bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="label">Item Terjual</div>
                            <div class="value">{{ $stats['item'] }}</div>
                        </div>
                        <div class="icon"><i class="fas fa-box-open"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card laporan-stat bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="label">Total Penjualan</div>
                            <div class="value">Rp {{ number_format($stats['penjualan'], 0, ',', '.') }}</div>
                        </div>
                        <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card laporan-stat bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="label">Rata-rata / Transaksi</div>
                            <div class="value">Rp {{ number_format($stats['rata_rata'], 0, ',', '.') }}</div>
                        </div>
                        <div class="icon"><i class="fas fa-chart-bar"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card table-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-list mr-2"></i>Rincian Transaksi</h5>
                </div>
                <div class="card-body p-0">
                    @if($transaksi->isEmpty())
                    <div class="empty-state p-4">
                        <i class="fas fa-inbox"></i>
                        <p>Tidak ada transaksi pada periode ini.</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th class="text-center">Item</th>
                                    <th class="text-right">Total</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksi as $item)
                                <tr>
                                    <td><strong style="white-space: nowrap;">{{ $item->kode_transaksi }}</strong></td>
                                    <td>{{ $item->tanggal->format('d M Y') }}</td>
                                    <td>{{ $item->user->name ?? '-' }}</td>
                                    <td class="text-center">{{ $item->detail->sum('qty') }}</td>
                                    <td class="text-right font-weight-bold">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $badge = 'warning';
                                            if ($item->status == 'sudah_bayar') { $badge = 'info'; }
                                            if ($item->status == 'selesai') { $badge = 'success'; }
                                        @endphp
                                        <span class="badge badge-{{ $badge }}">{{ ucwords(str_replace('_', ' ', $item->status)) }}</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="/admin/transaksi/{{ $item->id }}/struk" class="btn btn-outline btn-sm" title="Lihat struk"><i class="fas fa-receipt"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <th colspan="3" class="text-right">Total</th>
                                    <th class="text-center">{{ $stats['item'] }}</th>
                                    <th class="text-right">Rp {{ number_format($stats['penjualan'], 0, ',', '.') }}</th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card table-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-fire mr-2 text-danger"></i>Produk Terlaris</h5>
                </div>
                <div class="card-body p-0">
                    @if($produkTerlaris->isEmpty())
                    <div class="empty-state p-4">
                        <i class="fas fa-box-open"></i>
                        <p>Belum ada produk terjual pada periode ini.</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>Produk</th>
                                    <th class="text-center">Terjual</th>
                                    <th class="text-right">Omzet</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produkTerlaris as $index => $produk)
                                <tr>
                                    <td><span class="badge badge-success">{{ $index + 1 }}</span></td>
                                    <td>
                                        <strong>{{ $produk->produk->name ?? 'Produk dihapus' }}</strong>
                                    </td>
                                    <td class="text-center">{{ $produk->total_qty }}</td>
                                    <td class="text-right">Rp {{ number_format($produk->total_omzet, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
