<div class="container-fluid pt-2">
    <div class="row">
        <div class="col-md-12">
            <div class="page-header">
                <h2><i class="fas fa-tags me-2"></i>Manajemen Kategori</h2>
                <p>Kelola data kategori produk</p>
            </div>

            <a href="/admin/kategori/create" class="btn btn-primary mb-3"><i class="fas fa-plus me-2"></i>Tambah Kategori</a>

            @if(session()->has('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
            @endif
            @if(session()->has('error'))
                <div class="alert alert-danger"><i class="fas fa-times-circle me-2"></i>{{ session('error') }}</div>
            @endif

            <div class="card table-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Daftar Kategori</h5>
                </div>
                <div class="card-body p-0">
                    @if($kategori->isEmpty())
                    <div class="empty-state p-4">
                        <i class="fas fa-tag"></i>
                        <p>Belum ada data kategori.</p>
                    </div>
                    @else
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategori as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="/admin/kategori/{{$item->id}}/edit" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                                        <form action="/admin/kategori/{{$item->id}}" method="POST" style="display:inline;">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-outline btn-sm text-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')"><i class="fas fa-trash"></i></button>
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