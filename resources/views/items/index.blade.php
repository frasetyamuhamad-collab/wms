@extends('layouts.app', ['title' => 'Master Barang'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Master Barang</h1>
    <a href="{{ route('items.create') }}" class="btn btn-primary"><i data-lucide="plus"></i> Tambah</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th>Lokasi Rak</th><th>Minimum</th><th>Stok</th><th>Status</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->item_code }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>{{ $item->unit }}</td>
                        <td>{{ $item->rack_location ?: '-' }}</td>
                        <td>{{ $item->minimum_stock }}</td>
                        <td>{{ $item->current_stock }}</td>
                        <td>@include('partials.status-badge', ['status' => $item->stock_status])</td>
                        <td>
                            <div class="action-buttons justify-content-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('items.show', $item) }}"><i data-lucide="eye"></i></a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('items.edit', $item) }}"><i data-lucide="pencil"></i></a>
                                <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit"><i data-lucide="trash-2"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-secondary py-4">Belum ada barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $items->links() }}</div>
</div>
@endsection

