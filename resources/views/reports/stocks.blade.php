@extends('layouts.app', ['title' => 'Laporan Stok'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Laporan Stok</h1>
    <a href="{{ route('reports.stocks.export') }}" class="btn btn-success"><i data-lucide="download"></i> Export CSV</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Minimum</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr><td class="fw-semibold">{{ $item->item_code }}</td><td>{{ $item->item_name }}</td><td>{{ $item->category->name }}</td><td>{{ $item->current_stock }}</td><td>{{ $item->minimum_stock }}</td><td>@include('partials.status-badge', ['status' => $item->stock_status])</td></tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $items->links() }}</div>
</div>
@endsection
