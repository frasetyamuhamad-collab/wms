@extends('layouts.app', ['title' => 'Detail Barang Masuk'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">{{ $stockIn->transaction_number }}</h1>
    <a href="{{ auth()->user()->hasRole(['super_admin','admin_gudang']) ? route('stock-ins.index') : route('approvals.stock-ins') }}" class="btn btn-outline-secondary"><i data-lucide="arrow-left"></i> Kembali</a>
</div>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body row g-3">
        <div class="col-md-3"><div class="text-secondary small">Tanggal</div><div class="fw-semibold">{{ $stockIn->transaction_date->format('d M Y') }}</div></div>
        <div class="col-md-3"><div class="text-secondary small">Supplier</div><div class="fw-semibold">{{ $stockIn->supplier->name }}</div></div>
        <div class="col-md-3"><div class="text-secondary small">Status</div>@include('partials.status-badge', ['status' => $stockIn->status])</div>
        <div class="col-md-3"><div class="text-secondary small">Dibuat Oleh</div><div class="fw-semibold">{{ $stockIn->creator?->name }}</div></div>
        <div class="col-12"><div class="text-secondary small">Keterangan</div><div>{{ $stockIn->notes ?: '-' }}</div></div>
    </div>
</div>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white fw-semibold">
        Attachment
    </div>

    <div class="card-body">
        <div class="row g-3">

            @foreach ([
                'surat-jalan' => [
                    'label' => 'Surat Jalan',
                    'path' => $stockIn->delivery_note_path
                ],
                'invoice' => [
                    'label' => 'Invoice',
                    'path' => $stockIn->invoice_path
                ],
            ] as $type => $attachment)

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">

                        @if($attachment['path'])

                            <div class="d-flex justify-content-between align-items-center gap-3">

                                <div class="flex-grow-1 overflow-hidden">

                                    <div class="text-secondary small mb-1">
                                        {{ $attachment['label'] }}
                                    </div>

                                    <div class="fw-semibold text-truncate"
                                         title="{{ basename($attachment['path']) }}">
                                        {{ basename($attachment['path']) }}
                                    </div>

                                </div>

                                <div class="d-flex gap-2 flex-shrink-0">

                                    <a href="{{ route('stock-ins.attachments.view', [$stockIn, $type]) }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="btn btn-sm btn-outline-primary">
                                        <i data-lucide="eye"></i>
                                        Lihat
                                    </a>

                                    <a href="{{ route('stock-ins.attachments.download', [$stockIn, $type]) }}"
                                       class="btn btn-sm btn-outline-success">
                                        <i data-lucide="download"></i>
                                        Download
                                    </a>

                                </div>

                            </div>

                        @else

                            <div class="text-center py-3 text-muted">
                                <i data-lucide="file-x" class="mb-2"></i>
                                <div>{{ $attachment['label'] }}</div>
                                <small>Belum ada file</small>
                            </div>

                        @endif

                    </div>
                </div>

            @endforeach

        </div>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Barang</th><th>Qty</th><th>Harga</th><th>Keterangan</th></tr></thead>
            <tbody>
                @foreach ($stockIn->details as $detail)
                    <tr><td>{{ $detail->item->item_name }}</td><td>{{ $detail->qty }}</td><td>{{ $detail->price ? number_format($detail->price, 2) : '-' }}</td><td>{{ $detail->notes ?: '-' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
