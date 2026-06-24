<?php

namespace App\Repositories;

use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Database\Eloquent\Builder;

class StockTransactionRepository
{
    public function stockIns(array $filters = [])
    {
        return StockIn::with(['supplier', 'details.item', 'creator'])
            ->when($filters['date'] ?? null, fn (Builder $query, $date) => $query->whereDate('transaction_date', $date))
            ->when($filters['supplier_id'] ?? null, fn (Builder $query, $supplierId) => $query->where('supplier_id', $supplierId))
            ->when($filters['status'] ?? null, fn (Builder $query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public function stockOuts(array $filters = [])
    {
        return StockOut::with(['details.item', 'creator'])
            ->when($filters['date'] ?? null, fn (Builder $query, $date) => $query->whereDate('transaction_date', $date))
            ->when($filters['item_id'] ?? null, function (Builder $query, $itemId): void {
                $query->whereHas('details', fn (Builder $detailQuery) => $detailQuery->where('item_id', $itemId));
            })
            ->when($filters['status'] ?? null, fn (Builder $query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }
}

