@extends('layouts.app', ['title' => 'Laporan Barang Masuk'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Laporan Barang Masuk</h1>
    <a href="{{ route('reports.stock-ins.export', request()->query()) }}" class="btn btn-success"><i data-lucide="download"></i> Export CSV</a>
</div>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form class="row g-3" method="GET">
            <div class="col-md-3"><label class="form-label">Periode Awal</label><input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}"></div>
            <div class="col-md-3"><label class="form-label">Periode Akhir</label><input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}"></div>
            <div class="col-md-4"><label class="form-label">Supplier</label><select name="supplier_id" class="form-select"><option value="">Semua</option>@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>@endforeach</select></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-primary w-100" type="submit"><i data-lucide="filter"></i> Filter</button></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nomor</th><th>Tanggal</th><th>Supplier</th><th>Barang</th><th>Qty</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($stockIns as $stockIn)
                    @foreach ($stockIn->details as $detail)
                        <tr><td class="fw-semibold">{{ $stockIn->transaction_number }}</td><td>{{ $stockIn->transaction_date->format('d M Y') }}</td><td>{{ $stockIn->supplier->name }}</td><td>{{ $detail->item->item_name }}</td><td>{{ $detail->qty }}</td><td>@include('partials.status-badge', ['status' => $stockIn->status])</td></tr>
                    @endforeach
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $stockIns->links() }}</div>
</div>
@endsection

