@extends('layouts.app', ['title' => 'Detail Barang Keluar'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">{{ $stockOut->transaction_number }}</h1>
    <a href="{{ auth()->user()->hasRole(['super_admin','admin_gudang']) ? route('stock-outs.index') : route('approvals.stock-outs') }}" class="btn btn-outline-secondary"><i data-lucide="arrow-left"></i> Kembali</a>
</div>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body row g-3">
        <div class="col-md-3"><div class="text-secondary small">Tanggal</div><div class="fw-semibold">{{ $stockOut->transaction_date->format('d M Y') }}</div></div>
        <div class="col-md-3"><div class="text-secondary small">Tujuan</div><div class="fw-semibold">{{ $stockOut->destination }}</div></div>
        <div class="col-md-3"><div class="text-secondary small">Status</div>@include('partials.status-badge', ['status' => $stockOut->status])</div>
        <div class="col-md-3"><div class="text-secondary small">Dibuat Oleh</div><div class="fw-semibold">{{ $stockOut->creator?->name }}</div></div>
        <div class="col-12"><div class="text-secondary small">Keterangan</div><div>{{ $stockOut->notes ?: '-' }}</div></div>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Barang</th><th>Qty</th><th>Keterangan</th></tr></thead>
            <tbody>
                @foreach ($stockOut->details as $detail)
                    <tr><td>{{ $detail->item->item_name }}</td><td>{{ $detail->qty }}</td><td>{{ $detail->notes ?: '-' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
