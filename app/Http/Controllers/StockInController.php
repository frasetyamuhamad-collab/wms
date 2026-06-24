<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockInRequest;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\Supplier;
use App\Repositories\StockTransactionRepository;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StockInController extends Controller
{
    public function index(Request $request, StockTransactionRepository $repository): View
    {
        return view('stock_ins.index', [
            'stockIns' => $repository->stockIns($request->only(['date', 'supplier_id', 'status'])),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('stock_ins.form', [
            'stockIn' => new StockIn(['transaction_date' => now(), 'status' => 'draft']),
            'items' => Item::orderBy('item_name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(StockInRequest $request, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->storeAttachments($request, $data);
        $stockIn = $inventoryService->createStockIn($data);

        return redirect()->route('stock-ins.show', $stockIn)->with('success', 'Barang masuk berhasil dibuat.');
    }

    public function show(StockIn $stockIn): View
    {
        $stockIn->load(['supplier', 'details.item', 'creator', 'approver']);

        return view('stock_ins.show', compact('stockIn'));
    }

    public function edit(StockIn $stockIn): View
    {
        $stockIn->load('details');

        return view('stock_ins.form', [
            'stockIn' => $stockIn,
            'items' => Item::orderBy('item_name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(StockInRequest $request, StockIn $stockIn, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->storeAttachments($request, $data);
        $inventoryService->updateStockIn($stockIn, $data);

        return redirect()->route('stock-ins.show', $stockIn)->with('success', 'Barang masuk berhasil diperbarui.');
    }

    public function destroy(StockIn $stockIn): RedirectResponse
    {
        if ($stockIn->status !== 'draft') {
            return back()->withErrors(['status' => 'Hanya draft yang dapat dihapus.']);
        }

        $stockIn->delete();

        return redirect()->route('stock-ins.index')->with('success', 'Barang masuk berhasil dihapus.');
    }

    public function submit(StockIn $stockIn, InventoryService $inventoryService): RedirectResponse
    {
        $inventoryService->submit($stockIn);

        return redirect()->route('stock-ins.show', $stockIn)->with('success', 'Transaksi dikirim untuk approval.');
    }

    public function viewAttachment(StockIn $stockIn, string $type): BinaryFileResponse
    {
        $path = $this->attachmentPath($stockIn, $type);

        return response()->file(Storage::disk('public')->path($path));
    }

    public function downloadAttachment(StockIn $stockIn, string $type): BinaryFileResponse
    {
        $path = $this->attachmentPath($stockIn, $type);

        return response()->download(Storage::disk('public')->path($path));
    }

    private function storeAttachments(Request $request, array $data): array
    {
        if ($request->hasFile('delivery_note')) {
            $data['delivery_note_path'] = $request->file('delivery_note')->store('stock-ins', 'public');
        }

        if ($request->hasFile('invoice')) {
            $data['invoice_path'] = $request->file('invoice')->store('stock-ins', 'public');
        }

        return $data;
    }

    private function attachmentPath(StockIn $stockIn, string $type): string
    {
        $path = match ($type) {
            'surat-jalan' => $stockIn->delivery_note_path,
            'invoice' => $stockIn->invoice_path,
            default => null,
        };

        abort_if(! $path || ! Storage::disk('public')->exists($path), 404);

        return $path;
    }
}
