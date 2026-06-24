@extends('layouts.app', ['title' => 'Monitoring Stok'])

@section('content')
<h1 class="h4 mb-3">Monitoring Stok</h1>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th><th>Stok Saat Ini</th><th>Minimum Stok</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->item_code }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>{{ $item->current_stock }}</td>
                        <td>{{ $item->minimum_stock }}</td>
                        <td>@include('partials.status-badge', ['status' => $item->stock_status])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $items->links() }}</div>
</div>
@endsection

