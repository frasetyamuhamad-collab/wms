<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;

class DashboardService
{
    public function summary(): array
    {
        return [
            'total_items' => Item::count(),
            'total_stock' => Item::sum('current_stock'),
            'stock_in_today' => StockIn::whereDate('transaction_date', today())->where('status', 'approved')->count(),
            'stock_out_today' => StockOut::whereDate('transaction_date', today())->where('status', 'approved')->count(),
            'pending_approval' => StockIn::where('status', 'submitted')->count() + StockOut::where('status', 'submitted')->count(),
        ];
    }

    public function monthlyChart(): array
    {
        $months = collect(range(5, 0))->map(fn ($offset) => now()->subMonths($offset));

        return [
            'labels' => $months->map(fn ($date) => $date->format('M Y'))->values(),
            'stockIns' => $months->map(fn ($date) => StockIn::where('status', 'approved')
                ->whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->with('details')
                ->get()
                ->sum(fn ($stockIn) => $stockIn->details->sum('qty')))->values(),
            'stockOuts' => $months->map(fn ($date) => StockOut::where('status', 'approved')
                ->whereYear('transaction_date', $date->year)
                ->whereMonth('transaction_date', $date->month)
                ->with('details')
                ->get()
                ->sum(fn ($stockOut) => $stockOut->details->sum('qty')))->values(),
        ];
    }

    public function latestTransactions()
    {
        $stockIns = StockIn::with('details.item')->latest()->take(5)->get()->map(fn ($stockIn) => [
            'number' => $stockIn->transaction_number,
            'type' => 'Barang Masuk',
            'item' => $stockIn->details->pluck('item.item_name')->filter()->join(', '),
            'qty' => $stockIn->details->sum('qty'),
            'status' => $stockIn->status,
            'date' => $stockIn->transaction_date,
        ]);

        $stockOuts = StockOut::with('details.item')->latest()->take(5)->get()->map(fn ($stockOut) => [
            'number' => $stockOut->transaction_number,
            'type' => 'Barang Keluar',
            'item' => $stockOut->details->pluck('item.item_name')->filter()->join(', '),
            'qty' => $stockOut->details->sum('qty'),
            'status' => $stockOut->status,
            'date' => $stockOut->transaction_date,
        ]);

        return $stockIns->merge($stockOuts)->sortByDesc('date')->take(10)->values();
    }
}

