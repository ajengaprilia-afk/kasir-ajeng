<div class="container-fluid pt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="page-header">
                <h2><i class="fas fa-box me-2"></i>Manajemen Produk</h2>
                <p>Kelola data produk dan stok</p>
            </div>

            <a href="/admin/produk/create" class="btn btn-primary mb-3"><i class="fas fa-plus me-2"></i>Tambah Produk</a>

            @if(session()->has('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
            @endif
            @if(session()->has('error'))
                <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>{{ session('error') }}</div>
            @endif

            <div class="card table-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Daftar Produk</h5>
                </div>
                <div class="card-body p-0">
                    @if($produk->isEmpty())
                    <div class="empty-state p-4">
                        <i class="fas fa-box"></i>
                        <p>Belum ada data produk.</p>
                    </div>
                    @else
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Kategori</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produk as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" width="50" class="img-thumbnail border">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $item->category->name ?? '-' }}</td>
                                <td><strong>{{ $item->name }}</strong></td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->stock <= 5)
                                        <span class="badge badge-danger">{{ $item->stock }}</span>
                                    @else
                                        {{ $item->stock }}
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="/admin/produk/{{$item->id}}/edit" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                                        <form action="/admin/produk/{{$item->id}}" method="POST" style="display:inline;">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-outline btn-sm text-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')"><i class="fas fa-trash"></i></button>
                                        </form>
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