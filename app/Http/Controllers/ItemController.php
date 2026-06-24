<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        return view('items.index', [
            'items' => Item::with('category')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('items.form', [
            'item' => new Item(['current_stock' => 0]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ItemRequest $request, AuditLogService $auditLogService): RedirectResponse
    {
        $data = $request->validated();
        $data['current_stock'] = $request->filled('current_stock') ? $request->integer('current_stock') : 0;

        $item = Item::create($data);
        $auditLogService->record('create_item', $item, 'Membuat master barang.');

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Item $item): View
    {
        $item->load('category', 'stockInDetails.stockIn', 'stockOutDetails.stockOut');

        return view('items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        return view('items.form', [
            'item' => $item,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ItemRequest $request, Item $item, AuditLogService $auditLogService): RedirectResponse
    {
        $data = $request->validated();
        $data['current_stock'] = $request->filled('current_stock') ? $request->integer('current_stock') : 0;

        $item->update($data);
        $auditLogService->record('update_item', $item, 'Mengubah master barang.');

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item, AuditLogService $auditLogService): RedirectResponse
    {
        $auditLogService->record('delete_item', $item, 'Menghapus master barang.');
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
