@extends('layouts.app', ['title' => 'Laporan Barang Keluar'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Laporan Barang Keluar</h1>
    <a href="{{ route('reports.stock-outs.export', request()->query()) }}" class="btn btn-success"><i data-lucide="download"></i> Export CSV</a>
</div>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form class="row g-3" method="GET">
            <div class="col-md-3"><label class="form-label">Periode Awal</label><input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}"></div>
            <div class="col-md-3"><label class="form-label">Periode Akhir</label><input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}"></div>
            <div class="col-md-4"><label class="form-label">Barang</label><select name="item_id" class="form-select"><option value="">Semua</option>@foreach ($items as $item)<option value="{{ $item->id }}" @selected(request('item_id') == $item->id)>{{ $item->item_name }}</option>@endforeach</select></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-primary w-100" type="submit"><i data-lucide="filter"></i> Filter</button></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nomor</th><th>Tanggal</th><th>Barang</th><th>Qty</th><th>Tujuan</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($stockOuts as $stockOut)
                    @foreach ($stockOut->details as $detail)
                        <tr><td class="fw-semibold">{{ $stockOut->transaction_number }}</td><td>{{ $stockOut->transaction_date->format('d M Y') }}</td><td>{{ $detail->item->item_name }}</td><td>{{ $detail->qty }}</td><td>{{ $stockOut->destination }}</td><td>@include('partials.status-badge', ['status' => $stockOut->status])</td></tr>
                    @endforeach
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $stockOuts->links() }}</div>
</div>
@endsection

