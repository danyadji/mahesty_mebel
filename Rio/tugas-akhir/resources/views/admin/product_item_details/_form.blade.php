<style>
    .form-group label {
        font-weight: 700;
        color: #8A7650;
        margin-bottom: 8px;
    }
    .form-control {
        border-radius: 8px;
        border: 1px solid #DBCEA5;
        padding: 12px 16px;
        transition: all 0.3s ease;
    }
    .form-control:focus {
        border-color: #8A7650 !important;
        box-shadow: 0 0 0 0.2rem rgba(138, 118, 80, 0.25) !important;
    }
    .btn-submit {
        background: linear-gradient(135deg, #8A7650 0%, #6E5034 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        font-weight: 700;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(138, 118, 80, 0.3);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(138, 118, 80, 0.45);
        color: white;
    }
    .btn-cancel {
        background: #8E977D;
        border: none;
        color: white;
        padding: 12px 30px;
        font-weight: 700;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(142, 151, 125, 0.25);
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    .btn-cancel:hover {
        background: #778066;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(142, 151, 125, 0.4);
        color: white;
        text-decoration: none;
    }
</style>

<div class="form-group mb-3">
    <label for="name">Nama Varian</label>
    <input type="text" id="name" name="name" value="{{ old('name', $detail->name ?? '') }}" class="form-control" placeholder="Contoh: Kayu Jati / Ukuran Besar" required>
    @error('name') <div class="text-danger mt-1 small font-weight-bold">{{ $message }}</div> @enderror
</div>

<div class="form-group mb-3">
    <label for="size">Ukuran (Opsional)</label>
    <input type="text" id="size" name="size" value="{{ old('size', $detail->size ?? '') }}" class="form-control" placeholder="Contoh: 120x80 / L">
    @error('size') <div class="text-danger mt-1 small font-weight-bold">{{ $message }}</div> @enderror
</div>

<div class="form-group mb-3">
    <label for="price">Harga Varian (Rp)</label>
    <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $detail->price ?? 0) }}" class="form-control" required>
    @error('price') <div class="text-danger mt-1 small font-weight-bold">{{ $message }}</div> @enderror
</div>

<div class="form-group mb-4">
    <label for="stock">Stok Varian</label>
    <input type="number" id="stock" name="stock" value="{{ old('stock', $detail->stock ?? 0) }}" class="form-control" required>
    @error('stock') <div class="text-danger mt-1 small font-weight-bold">{{ $message }}</div> @enderror
</div>

<div class="form-group mb-4">
    <label for="description">Deskripsi Varian (Opsional)</label>
    <textarea id="description" name="description" class="form-control" rows="4" placeholder="Detail deskripsi khusus untuk varian ini...">{{ old('description', $detail->description ?? '') }}</textarea>
    @error('description') <div class="text-danger mt-1 small font-weight-bold">{{ $message }}</div> @enderror
</div>

<div style="margin-top: 25px; display: flex; gap: 12px;">
    <button class="btn-submit" type="submit"><i class="fas fa-save mr-1"></i> Simpan Varian</button>
    <a href="{{ route('admin.barang.details.index', $barang->id) }}" class="btn-cancel"><i class="fas fa-times mr-1"></i> Batal</a>
</div>
