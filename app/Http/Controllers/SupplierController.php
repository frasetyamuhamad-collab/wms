<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        return view('suppliers.index', [
            'suppliers' => Supplier::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('suppliers.form', ['supplier' => new Supplier()]);
    }

    public function store(SupplierRequest $request, AuditLogService $auditLogService): RedirectResponse
    {
        $supplier = Supplier::create($request->validated());
        $auditLogService->record('create_supplier', $supplier, 'Membuat supplier.');

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.form', compact('supplier'));
    }

    public function update(SupplierRequest $request, Supplier $supplier, AuditLogService $auditLogService): RedirectResponse
    {
        $supplier->update($request->validated());
        $auditLogService->record('update_supplier', $supplier, 'Mengubah supplier.');

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier, AuditLogService $auditLogService): RedirectResponse
    {
        $auditLogService->record('delete_supplier', $supplier, 'Menghapus supplier.');
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus.');
    }
}

