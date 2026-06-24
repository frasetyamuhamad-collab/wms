<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApprovalRequest;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function stockIns(): View
    {
        return view('approvals.stock_ins', [
            'stockIns' => StockIn::with(['supplier', 'details'])->where('status', 'submitted')->latest()->paginate(10),
        ]);
    }

    public function stockOuts(): View
    {
        return view('approvals.stock_outs', [
            'stockOuts' => StockOut::with(['details.item'])->where('status', 'submitted')->latest()->paginate(10),
        ]);
    }

    public function approveStockIn(ApprovalRequest $request, StockIn $stockIn, InventoryService $inventoryService): RedirectResponse
    {
        $inventoryService->approveStockIn($stockIn, $request->input('notes'));

        return back()->with('success', 'Barang masuk disetujui dan stok ditambahkan.');
    }

    public function rejectStockIn(ApprovalRequest $request, StockIn $stockIn, InventoryService $inventoryService): RedirectResponse
    {
        $inventoryService->reject($stockIn, 'stock_in', $request->input('notes'));

        return back()->with('success', 'Barang masuk ditolak.');
    }

    public function approveStockOut(ApprovalRequest $request, StockOut $stockOut, InventoryService $inventoryService): RedirectResponse
    {
        $inventoryService->approveStockOut($stockOut, $request->input('notes'));

        return back()->with('success', 'Barang keluar disetujui dan stok dikurangi.');
    }

    public function rejectStockOut(ApprovalRequest $request, StockOut $stockOut, InventoryService $inventoryService): RedirectResponse
    {
        $inventoryService->reject($stockOut, 'stock_out', $request->input('notes'));

        return back()->with('success', 'Barang keluar ditolak.');
    }
}

