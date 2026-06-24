@extends('layouts.app', ['title' => 'Barang Keluar'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Barang Keluar</h1>
    <a href="{{ route('stock-outs.create') }}" class="btn btn-primary"><i data-lucide="plus"></i> Tambah</a>
</div>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form class="row g-3" method="GET">
            <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" value="{{ request('date') }}"></div>
            <div class="col-md-4"><label class="form-label">Barang</label><select name="item_id" class="form-select"><option value="">Semua</option>@foreach ($items as $item)<option value="{{ $item->id }}" @selected(request('item_id') == $item->id)>{{ $item->item_name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">Semua</option>@foreach (['draft', 'submitted', 'approved', 'rejected'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-primary w-100" type="submit"><i data-lucide="filter"></i> Filter</button></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nomor</th><th>Tanggal</th><th>Barang</th><th>Qty</th><th>Tujuan</th><th>Status</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @forelse ($stockOuts as $stockOut)
                    <tr>
                        <td class="fw-semibold">{{ $stockOut->transaction_number }}</td>
                        <td>{{ $stockOut->transaction_date->format('d M Y') }}</td>
                        <td>{{ $stockOut->details->pluck('item.item_name')->join(', ') }}</td>
                        <td>{{ $stockOut->details->sum('qty') }}</td>
                        <td>{{ $stockOut->destination }}</td>
                        <td>@include('partials.status-badge', ['status' => $stockOut->status])</td>
                        <td><div class="action-buttons justify-content-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('stock-outs.show', $stockOut) }}"><i data-lucide="eye"></i></a>@if ($stockOut->status === 'draft')<a class="btn btn-sm btn-outline-primary" href="{{ route('stock-outs.edit', $stockOut) }}"><i data-lucide="pencil"></i></a><form method="POST" action="{{ route('stock-outs.submit', $stockOut) }}">@csrf<button class="btn btn-sm btn-outline-success" type="submit"><i data-lucide="send"></i></button></form>@endif</div></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada transaksi barang keluar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $stockOuts->links() }}</div>
</div>
@endsection

