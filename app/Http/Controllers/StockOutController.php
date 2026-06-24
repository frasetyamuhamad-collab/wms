<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockOutRequest;
use App\Models\Item;
use App\Models\StockOut;
use App\Repositories\StockTransactionRepository;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOutController extends Controller
{
    public function index(Request $request, StockTransactionRepository $repository): View
    {
        return view('stock_outs.index', [
            'stockOuts' => $repository->stockOuts($request->only(['date', 'item_id', 'status'])),
            'items' => Item::orderBy('item_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('stock_outs.form', [
            'stockOut' => new StockOut(['transaction_date' => now(), 'status' => 'draft']),
            'items' => Item::orderBy('item_name')->get(),
        ]);
    }

    public function store(StockOutRequest $request, InventoryService $inventoryService): RedirectResponse
    {
        $stockOut = $inventoryService->createStockOut($request->validated());

        return redirect()->route('stock-outs.show', $stockOut)->with('success', 'Barang keluar berhasil dibuat.');
    }

    public function show(StockOut $stockOut): View
    {
        $stockOut->load(['details.item', 'creator', 'approver']);

        return view('stock_outs.show', compact('stockOut'));
    }

    public function edit(StockOut $stockOut): View
    {
        $stockOut->load('details');

        return view('stock_outs.form', [
            'stockOut' => $stockOut,
            'items' => Item::orderBy('item_name')->get(),
        ]);
    }

    public function update(StockOutRequest $request, StockOut $stockOut, InventoryService $inventoryService): RedirectResponse
    {
        $inventoryService->updateStockOut($stockOut, $request->validated());

        return redirect()->route('stock-outs.show', $stockOut)->with('success', 'Barang keluar berhasil diperbarui.');
    }

    public function destroy(StockOut $stockOut): RedirectResponse
    {
        if ($stockOut->status !== 'draft') {
            return back()->withErrors(['status' => 'Hanya draft yang dapat dihapus.']);
        }

        $stockOut->delete();

        return redirect()->route('stock-outs.index')->with('success', 'Barang keluar berhasil dihapus.');
    }

    public function submit(StockOut $stockOut, InventoryService $inventoryService): RedirectResponse
    {
        $inventoryService->submit($stockOut);

        return redirect()->route('stock-outs.show', $stockOut)->with('success', 'Transaksi dikirim untuk approval.');
    }
}

