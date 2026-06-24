@extends('layouts.app', ['title' => $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier'])

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">{{ $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier' }}</div>
    <div class="card-body">
        <form method="POST" action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}">
            @csrf
            @if ($supplier->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Supplier</label><input name="name" class="form-control" value="{{ old('name', $supplier->name) }}" required></div>
                <div class="col-md-6"><label class="form-label">PIC</label><input name="pic" class="form-control" value="{{ old('pic', $supplier->pic) }}"></div>
                <div class="col-md-6"><label class="form-label">Nomor Telepon</label><input name="phone" class="form-control" value="{{ old('phone', $supplier->phone) }}"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $supplier->email) }}"></div>
                <div class="col-12"><label class="form-label">Alamat</label><textarea name="address" class="form-control" rows="3">{{ old('address', $supplier->address) }}</textarea></div>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

