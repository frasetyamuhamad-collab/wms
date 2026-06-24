<?php

namespace App\Services;

use App\Models\ApprovalLog;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function __construct(private AuditLogService $auditLogService)
    {
    }

    public function nextNumber(string $prefix, string $table): string
    {
        $date = now()->format('Ymd');
        $count = DB::table($table)->whereDate('created_at', today())->count() + 1;

        return sprintf('%s-%s-%04d', $prefix, $date, $count);
    }

    public function createStockIn(array $data): StockIn
    {
        return DB::transaction(function () use ($data): StockIn {
            $details = $data['items'];
            unset($data['items'], $data['delivery_note'], $data['invoice']);

            $stockIn = StockIn::create($data + [
                'transaction_number' => $this->nextNumber('IN', 'stock_ins'),
                'status' => 'draft',
                'created_by' => Auth::id(),
            ]);

            $stockIn->details()->createMany($details);
            $this->auditLogService->record('create_stock_in', $stockIn, 'Membuat transaksi barang masuk.');

            return $stockIn;
        });
    }

    public function updateStockIn(StockIn $stockIn, array $data): StockIn
    {
        if ($stockIn->status !== 'draft') {
            throw ValidationException::withMessages(['status' => 'Transaksi hanya bisa diubah saat masih draft.']);
        }

        return DB::transaction(function () use ($stockIn, $data): StockIn {
            $details = $data['items'];
            unset($data['items'], $data['delivery_note'], $data['invoice']);

            $stockIn->update($data);
            $stockIn->details()->delete();
            $stockIn->details()->createMany($details);
            $this->auditLogService->record('update_stock_in', $stockIn, 'Mengubah transaksi barang masuk.');

            return $stockIn;
        });
    }

    public function createStockOut(array $data): StockOut
    {
        return DB::transaction(function () use ($data): StockOut {
            $details = $data['items'];
            unset($data['items']);

            $stockOut = StockOut::create($data + [
                'transaction_number' => $this->nextNumber('OUT', 'stock_outs'),
                'status' => 'draft',
                'created_by' => Auth::id(),
            ]);

            $stockOut->details()->createMany($details);
            $this->auditLogService->record('create_stock_out', $stockOut, 'Membuat transaksi barang keluar.');

            return $stockOut;
        });
    }

    public function updateStockOut(StockOut $stockOut, array $data): StockOut
    {
        if ($stockOut->status !== 'draft') {
            throw ValidationException::withMessages(['status' => 'Transaksi hanya bisa diubah saat masih draft.']);
        }

        return DB::transaction(function () use ($stockOut, $data): StockOut {
            $details = $data['items'];
            unset($data['items']);

            $stockOut->update($data);
            $stockOut->details()->delete();
            $stockOut->details()->createMany($details);
            $this->auditLogService->record('update_stock_out', $stockOut, 'Mengubah transaksi barang keluar.');

            return $stockOut;
        });
    }

    public function submit(object $transaction): void
    {
        if ($transaction->status !== 'draft') {
            throw ValidationException::withMessages(['status' => 'Hanya draft yang bisa disubmit.']);
        }

        $transaction->update(['status' => 'submitted']);
        $this->auditLogService->record('submit_transaction', $transaction, 'Submit transaksi untuk approval.');
    }

    public function approveStockIn(StockIn $stockIn, ?string $notes = null): void
    {
        if ($stockIn->status !== 'submitted') {
            throw ValidationException::withMessages(['status' => 'Hanya transaksi submitted yang bisa disetujui.']);
        }

        DB::transaction(function () use ($stockIn, $notes): void {
            $stockIn->load('details.item');

            foreach ($stockIn->details as $detail) {
                $detail->item->increment('current_stock', $detail->qty);
            }

            $stockIn->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            $this->logApproval('stock_in', $stockIn->id, 'approved', $notes);
            $this->auditLogService->record('approve_stock_in', $stockIn, 'Menyetujui transaksi barang masuk.');
        });
    }

    public function approveStockOut(StockOut $stockOut, ?string $notes = null): void
    {
        if ($stockOut->status !== 'submitted') {
            throw ValidationException::withMessages(['status' => 'Hanya transaksi submitted yang bisa disetujui.']);
        }

        DB::transaction(function () use ($stockOut, $notes): void {
            $stockOut->load('details.item');

            foreach ($stockOut->details as $detail) {
                $item = Item::lockForUpdate()->findOrFail($detail->item_id);

                if ($detail->qty > $item->current_stock) {
                    throw ValidationException::withMessages(['qty' => "Stok {$item->item_name} tidak mencukupi."]);
                }

                $item->decrement('current_stock', $detail->qty);
            }

            $stockOut->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            $this->logApproval('stock_out', $stockOut->id, 'approved', $notes);
            $this->auditLogService->record('approve_stock_out', $stockOut, 'Menyetujui transaksi barang keluar.');
        });
    }

    public function reject(object $transaction, string $type, ?string $notes = null): void
    {
        if ($transaction->status !== 'submitted') {
            throw ValidationException::withMessages(['status' => 'Hanya transaksi submitted yang bisa ditolak.']);
        }

        $transaction->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $this->logApproval($type, $transaction->id, 'rejected', $notes);
        $this->auditLogService->record('reject_transaction', $transaction, 'Menolak transaksi.');
    }

    private function logApproval(string $type, int $transactionId, string $status, ?string $notes): void
    {
        ApprovalLog::create([
            'transaction_type' => $type,
            'transaction_id' => $transactionId,
            'approver_id' => Auth::id(),
            'status' => $status,
            'notes' => $notes,
        ]);
    }
}

