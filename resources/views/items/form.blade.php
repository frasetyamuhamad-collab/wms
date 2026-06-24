@extends('layouts.app', ['title' => $item->exists ? 'Edit Barang' : 'Tambah Barang'])

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">{{ $item->exists ? 'Edit Barang' : 'Tambah Barang' }}</div>
    <div class="card-body">
        <form method="POST" action="{{ $item->exists ? route('items.update', $item) : route('items.store') }}">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Kode Barang</label><input name="item_code" class="form-control" value="{{ old('item_code', $item->item_code) }}" required></div>
                <div class="col-md-8"><label class="form-label">Nama Barang</label><input name="item_name" class="form-control" value="{{ old('item_name', $item->item_name) }}" required></div>
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Satuan</label><input name="unit" class="form-control" value="{{ old('unit', $item->unit) }}" required></div>
                <div class="col-md-3"><label class="form-label">Lokasi Rak</label><input name="rack_location" class="form-control" value="{{ old('rack_location', $item->rack_location) }}"></div>
                <div class="col-md-6"><label class="form-label">Minimum Stok</label><input type="number" min="0" name="minimum_stock" class="form-control" value="{{ old('minimum_stock', $item->minimum_stock ?? 0) }}" required></div>
                <div class="col-md-6"><label class="form-label">Stok Saat Ini</label><input type="number" min="0" name="current_stock" class="form-control" value="{{ old('current_stock', $item->current_stock ?? 0) }}"></div>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button>
                <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

