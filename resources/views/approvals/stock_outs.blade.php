@extends('layouts.app', ['title' => 'Approval Barang Keluar'])

@section('content')
<h1 class="h4 mb-3">Approval Barang Keluar</h1>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nomor Transaksi</th><th>Barang</th><th>Qty</th><th>Status</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @forelse ($stockOuts as $stockOut)
                    <tr>
                        <td class="fw-semibold">{{ $stockOut->transaction_number }}</td>
                        <td>{{ $stockOut->details->pluck('item.item_name')->join(', ') }}</td>
                        <td>{{ $stockOut->details->sum('qty') }}</td>
                        <td>@include('partials.status-badge', ['status' => $stockOut->status])</td>
                        <td>
                            <div class="action-buttons justify-content-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('stock-outs.show', $stockOut) }}"><i data-lucide="eye"></i></a>
                                <form method="POST" action="{{ route('approvals.stock-outs.approve', $stockOut) }}">@csrf<button class="btn btn-sm btn-success" type="submit"><i data-lucide="check"></i> Approve</button></form>
                                <form method="POST" action="{{ route('approvals.stock-outs.reject', $stockOut) }}" onsubmit="return confirm('Tolak transaksi ini?')">@csrf<button class="btn btn-sm btn-outline-danger" type="submit"><i data-lucide="x"></i> Reject</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada approval barang keluar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $stockOuts->links() }}</div>
</div>
@endsection

