@extends('layouts.app', ['title' => 'Approval Barang Masuk'])

@section('content')
<h1 class="h4 mb-3">Approval Barang Masuk</h1>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nomor Transaksi</th><th>Supplier</th><th>Qty</th><th>Status</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @forelse ($stockIns as $stockIn)
                    <tr>
                        <td class="fw-semibold">{{ $stockIn->transaction_number }}</td>
                        <td>{{ $stockIn->supplier->name }}</td>
                        <td>{{ $stockIn->details->sum('qty') }}</td>
                        <td>@include('partials.status-badge', ['status' => $stockIn->status])</td>
                        <td>
                            <div class="action-buttons justify-content-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('stock-ins.show', $stockIn) }}"><i data-lucide="eye"></i></a>
                                <form method="POST" action="{{ route('approvals.stock-ins.approve', $stockIn) }}">@csrf<button class="btn btn-sm btn-success" type="submit"><i data-lucide="check"></i> Approve</button></form>
                                <form method="POST" action="{{ route('approvals.stock-ins.reject', $stockIn) }}" onsubmit="return confirm('Tolak transaksi ini?')">@csrf<button class="btn btn-sm btn-outline-danger" type="submit"><i data-lucide="x"></i> Reject</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada approval barang masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $stockIns->links() }}</div>
</div>
@endsection

