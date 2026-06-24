@extends('layouts.app', ['title' => $stockIn->exists ? 'Edit Barang Masuk' : 'Tambah Barang Masuk'])

@php
    $detailRows = old('items', $stockIn->exists ? $stockIn->details->map(fn ($detail) => [
        'item_id' => $detail->item_id,
        'qty' => $detail->qty,
        'price' => $detail->price,
        'notes' => $detail->notes,
    ])->toArray() : [['item_id' => '', 'qty' => 1, 'price' => '', 'notes' => '']]);
@endphp

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $stockIn->exists ? route('stock-ins.update', $stockIn) : route('stock-ins.store') }}">
    @csrf
    @if ($stockIn->exists) @method('PUT') @endif
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-semibold">Header Transaksi</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Nomor Transaksi</label><input class="form-control" value="{{ $stockIn->transaction_number ?: 'Auto Generate' }}" disabled></div>
            <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', optional($stockIn->transaction_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
            <div class="col-md-4">
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">Pilih supplier</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(old('supplier_id', $stockIn->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6"><label class="form-label">Upload Surat Jalan</label><input type="file" name="delivery_note" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Upload Invoice</label><input type="file" name="invoice" class="form-control"></div>
            <div class="col-12"><label class="form-label">Keterangan</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $stockIn->notes) }}</textarea></div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Detail Barang</span>
            <button class="btn btn-sm btn-outline-primary" type="button" id="addRow"><i data-lucide="plus"></i> Baris</button>
        </div>
        <div class="table-responsive">
            <table class="table mb-0" id="detailTable">
                <thead><tr><th style="min-width:240px;">Barang</th><th>Qty</th><th>Harga</th><th>Keterangan</th><th></th></tr></thead>
                <tbody>
                    @foreach ($detailRows as $i => $row)
                        <tr>
                            <td><select name="items[{{ $i }}][item_id]" class="form-select" required><option value="">Pilih barang</option>@foreach ($items as $item)<option value="{{ $item->id }}" @selected(($row['item_id'] ?? '') == $item->id)>{{ $item->item_code }} - {{ $item->item_name }}</option>@endforeach</select></td>
                            <td><input type="number" min="1" name="items[{{ $i }}][qty]" class="form-control" value="{{ $row['qty'] ?? 1 }}" required></td>
                            <td><input type="number" min="0" step="0.01" name="items[{{ $i }}][price]" class="form-control" value="{{ $row['price'] ?? '' }}"></td>
                            <td><input name="items[{{ $i }}][notes]" class="form-control" value="{{ $row['notes'] ?? '' }}"></td>
                            <td><button type="button" class="btn btn-outline-danger remove-row"><i data-lucide="trash-2"></i></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button>
            <a href="{{ route('stock-ins.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const stockInItems = @json($items->map(fn ($item) => ['id' => $item->id, 'label' => $item->item_code.' - '.$item->item_name])->values());
    let stockInRow = {{ count($detailRows) }};
    document.getElementById('addRow').addEventListener('click', function () {
        const options = stockInItems.map(item => `<option value="${item.id}">${item.label}</option>`).join('');
        document.querySelector('#detailTable tbody').insertAdjacentHTML('beforeend', `
            <tr>
                <td><select name="items[${stockInRow}][item_id]" class="form-select" required><option value="">Pilih barang</option>${options}</select></td>
                <td><input type="number" min="1" name="items[${stockInRow}][qty]" class="form-control" value="1" required></td>
                <td><input type="number" min="0" step="0.01" name="items[${stockInRow}][price]" class="form-control"></td>
                <td><input name="items[${stockInRow}][notes]" class="form-control"></td>
                <td><button type="button" class="btn btn-outline-danger remove-row"><i data-lucide="trash-2"></i></button></td>
            </tr>`);
        stockInRow++;
        window.lucide?.createIcons({ attrs: { width: 18, height: 18 } });
    });
    document.addEventListener('click', event => {
        if (event.target.closest('.remove-row') && document.querySelectorAll('#detailTable tbody tr').length > 1) {
            event.target.closest('tr').remove();
        }
    });
</script>
@endpush

