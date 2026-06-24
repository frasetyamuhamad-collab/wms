@extends('layouts.app', ['title' => 'Barang Masuk'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Barang Masuk</h1>
    <a href="{{ route('stock-ins.create') }}" class="btn btn-primary"><i data-lucide="plus"></i> Tambah</a>
</div>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form class="row g-3" method="GET">
            <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" value="{{ request('date') }}"></div>
            <div class="col-md-4">
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach (['draft', 'submitted', 'approved', 'rejected'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-primary w-100" type="submit"><i data-lucide="filter"></i> Filter</button></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nomor</th><th>Tanggal</th><th>Supplier</th><th>Qty</th><th>Status</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @forelse ($stockIns as $stockIn)
                    <tr>
                        <td class="fw-semibold">{{ $stockIn->transaction_number }}</td>
                        <td>{{ $stockIn->transaction_date->format('d M Y') }}</td>
                        <td>{{ $stockIn->supplier->name }}</td>
                        <td>{{ $stockIn->details->sum('qty') }}</td>
                        <td>@include('partials.status-badge', ['status' => $stockIn->status])</td>
                        <td>
                            <div class="action-buttons justify-content-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('stock-ins.show', $stockIn) }}"><i data-lucide="eye"></i></a>
                                @if ($stockIn->status === 'draft')
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('stock-ins.edit', $stockIn) }}"><i data-lucide="pencil"></i></a>
                                    <form method="POST" action="{{ route('stock-ins.submit', $stockIn) }}">@csrf<button class="btn btn-sm btn-outline-success" type="submit"><i data-lucide="send"></i></button></form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada transaksi barang masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $stockIns->links() }}</div>
</div>
@endsection

