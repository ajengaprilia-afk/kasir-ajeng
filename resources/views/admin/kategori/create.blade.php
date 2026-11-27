<div class="container-fluid pt-2">
    <div class="row">
        <div class="col-md-6">
            <div class="card form-card">
                <div class="card-header bg-white">
                    <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Kategori</h4>
                </div>
                <div class="card-body">
                    <a href="/admin/kategori" class="btn btn-outline mb-3"><i class="fas fa-arrow-left me-2"></i>Kembali</a>

                    <form action="/admin/kategori" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="name"><b>Nama Kategori</b></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Masukkan nama kategori" value="{{ old('name') }}">

                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>