@extends('layouts.app', ['title' => $category->exists ? 'Edit Kategori' : 'Tambah Kategori'])

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">{{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</div>
    <div class="card-body">
        <form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
            @csrf
            @if ($category->exists) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>
            </div>
            <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

