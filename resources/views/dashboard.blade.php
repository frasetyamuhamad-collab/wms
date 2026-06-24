@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
<div class="row g-3 mb-4">
    @foreach ([
        ['label' => 'Total Barang', 'value' => $summary['total_items'], 'icon' => 'package'],
        ['label' => 'Total Stok', 'value' => $summary['total_stock'], 'icon' => 'boxes'],
        ['label' => 'Barang Masuk Hari Ini', 'value' => $summary['stock_in_today'], 'icon' => 'log-in'],
        ['label' => 'Barang Keluar Hari Ini', 'value' => $summary['stock_out_today'], 'icon' => 'log-out'],
        ['label' => 'Pending Approval', 'value' => $summary['pending_approval'], 'icon' => 'clock'],
    ] as $card)
        <div class="col-12 col-sm-6 col-xl">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small">{{ $card['label'] }}</div>
                        <div class="h3 mb-0">{{ number_format($card['value']) }}</div>
                    </div>
                    <i data-lucide="{{ $card['icon'] }}" class="text-primary"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-12 col-xl-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Barang Masuk & Keluar Bulanan</div>
            <div class="card-body">
                <canvas id="monthlyChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Transaksi Terbaru</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Jenis</th>
                            <th>Qty</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td class="fw-semibold">{{ $transaction['number'] }}</td>
                                <td>{{ $transaction['type'] }}</td>
                                <td>{{ $transaction['qty'] }}</td>
                                <td>@include('partials.status-badge', ['status' => $transaction['status']])</td>
                                <td>{{ optional($transaction['date'])->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: @json($chart['labels']),
            datasets: [
                { label: 'Barang Masuk', data: @json($chart['stockIns']), backgroundColor: '#1677ff' },
                { label: 'Barang Keluar', data: @json($chart['stockOuts']), backgroundColor: '#20a67a' }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
