@extends('layouts.app', ['title' => 'Detail Barang'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">{{ $item->item_name }}</h1>
    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary"><i data-lucide="arrow-left"></i> Kembali</a>
</div>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-secondary small">Kode Barang</div><div class="fw-semibold mb-3">{{ $item->item_code }}</div>
                <div class="text-secondary small">Kategori</div><div class="fw-semibold mb-3">{{ $item->category->name }}</div>
                <div class="text-secondary small">Lokasi</div><div class="fw-semibold mb-3">{{ $item->rack_location ?: '-' }}</div>
                <div class="text-secondary small">Status</div>@include('partials.status-badge', ['status' => $item->stock_status])
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Ringkasan Stok</div>
            <div class="card-body row text-center">
                <div class="col"><div class="h2">{{ $item->current_stock }}</div><div class="text-secondary">Stok Saat Ini</div></div>
                <div class="col"><div class="h2">{{ $item->minimum_stock }}</div><div class="text-secondary">Minimum Stok</div></div>
                <div class="col"><div class="h2">{{ $item->unit }}</div><div class="text-secondary">Satuan</div></div>
            </div>
        </div>
    </div>
</div>
@endsection

