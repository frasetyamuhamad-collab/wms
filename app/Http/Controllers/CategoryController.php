<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', [
            'categories' => Category::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('categories.form', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request, AuditLogService $auditLogService): RedirectResponse
    {
        $category = Category::create($request->validated());
        $auditLogService->record('create_category', $category, 'Membuat kategori barang.');

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category, AuditLogService $auditLogService): RedirectResponse
    {
        $category->update($request->validated());
        $auditLogService->record('update_category', $category, 'Mengubah kategori barang.');

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category, AuditLogService $auditLogService): RedirectResponse
    {
        $auditLogService->record('delete_category', $category, 'Menghapus kategori barang.');
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}

