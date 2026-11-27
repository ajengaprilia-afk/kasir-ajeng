<div class="container-fluid pt-2">
    <div class="row">
        <div class="col-md-6">
            <div class="card form-card">
                <div class="card-header bg-white">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Produk</h4>
                </div>
                <div class="card-body">
                    <a href="/admin/produk" class="btn btn-outline mb-3"><i class="fas fa-arrow-left me-2"></i>Kembali</a>

                    <form action="/admin/produk/{{ $produk->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <div class="form-group mb-3">
                            <label for="category_id"><b>Kategori</b></label>
                            <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                @foreach ($kategori as $item)
                                    <option value="{{ $item->id }}" {{ old('category_id', $produk->category_id) == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="name"><b>Nama Produk</b></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Masukkan nama produk" value="{{ old('name', $produk->name) }}">
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="image"><b>Pilih Gambar</b></label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            @if($produk->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $produk->image) }}" width="100" class="img-thumbnail border" alt="Gambar saat ini">
                            </div>
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                            @endif
                            @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="price"><b>Harga</b></label>
                            <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" placeholder="Harga" value="{{ old('price', $produk->price) }}">
                            @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="stock"><b>Stok</b></label>
                            <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" placeholder="Stok" value="{{ old('stock', $produk->stock) }}">
                            @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>