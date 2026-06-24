@extends('layouts.app', ['title' => $stockOut->exists ? 'Edit Barang Keluar' : 'Tambah Barang Keluar'])

@php
    $detailRows = old('items', $stockOut->exists ? $stockOut->details->map(fn ($detail) => [
        'item_id' => $detail->item_id,
        'qty' => $detail->qty,
        'notes' => $detail->notes,
    ])->toArray() : [['item_id' => '', 'qty' => 1, 'notes' => '']]);
@endphp

@section('content')
<form method="POST" action="{{ $stockOut->exists ? route('stock-outs.update', $stockOut) : route('stock-outs.store') }}">
    @csrf
    @if ($stockOut->exists) @method('PUT') @endif
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-semibold">Header Transaksi</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Nomor Transaksi</label><input class="form-control" value="{{ $stockOut->transaction_number ?: 'Auto Generate' }}" disabled></div>
            <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', optional($stockOut->transaction_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
            <div class="col-md-4"><label class="form-label">Tujuan Pengeluaran</label><input name="destination" class="form-control" value="{{ old('destination', $stockOut->destination) }}" required></div>
            <div class="col-12"><label class="form-label">Keterangan</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $stockOut->notes) }}</textarea></div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center"><span class="fw-semibold">Detail Barang</span><button class="btn btn-sm btn-outline-primary" type="button" id="addRow"><i data-lucide="plus"></i> Baris</button></div>
        <div class="table-responsive">
            <table class="table mb-0" id="detailTable">
                <thead><tr><th style="min-width:260px;">Barang</th><th>Qty</th><th>Keterangan</th><th></th></tr></thead>
                <tbody>
                    @foreach ($detailRows as $i => $row)
                        <tr>
                            <td><select name="items[{{ $i }}][item_id]" class="form-select" required><option value="">Pilih barang</option>@foreach ($items as $item)<option value="{{ $item->id }}" @selected(($row['item_id'] ?? '') == $item->id)>{{ $item->item_code }} - {{ $item->item_name }} (Stok: {{ $item->current_stock }})</option>@endforeach</select></td>
                            <td><input type="number" min="1" name="items[{{ $i }}][qty]" class="form-control" value="{{ $row['qty'] ?? 1 }}" required></td>
                            <td><input name="items[{{ $i }}][notes]" class="form-control" value="{{ $row['notes'] ?? '' }}"></td>
                            <td><button type="button" class="btn btn-outline-danger remove-row"><i data-lucide="trash-2"></i></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white"><button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button> <a href="{{ route('stock-outs.index') }}" class="btn btn-outline-secondary">Batal</a></div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const stockOutItems = @json($items->map(fn ($item) => ['id' => $item->id, 'label' => $item->item_code.' - '.$item->item_name.' (Stok: '.$item->current_stock.')'])->values());
    let stockOutRow = {{ count($detailRows) }};
    document.getElementById('addRow').addEventListener('click', function () {
        const options = stockOutItems.map(item => `<option value="${item.id}">${item.label}</option>`).join('');
        document.querySelector('#detailTable tbody').insertAdjacentHTML('beforeend', `<tr><td><select name="items[${stockOutRow}][item_id]" class="form-select" required><option value="">Pilih barang</option>${options}</select></td><td><input type="number" min="1" name="items[${stockOutRow}][qty]" class="form-control" value="1" required></td><td><input name="items[${stockOutRow}][notes]" class="form-control"></td><td><button type="button" class="btn btn-outline-danger remove-row"><i data-lucide="trash-2"></i></button></td></tr>`);
        stockOutRow++;
        window.lucide?.createIcons({ attrs: { width: 18, height: 18 } });
    });
    document.addEventListener('click', event => {
        if (event.target.closest('.remove-row') && document.querySelectorAll('#detailTable tbody tr').length > 1) {
            event.target.closest('tr').remove();
        }
    });
</script>
@endpush

