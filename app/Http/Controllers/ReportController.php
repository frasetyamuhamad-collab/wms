<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function stockIns(Request $request): View
    {
        return view('reports.stock_ins', [
            'stockIns' => $this->stockInQuery($request)->paginate(15)->withQueryString(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function stockOuts(Request $request): View
    {
        return view('reports.stock_outs', [
            'stockOuts' => $this->stockOutQuery($request)->paginate(15)->withQueryString(),
            'items' => Item::orderBy('item_name')->get(),
        ]);
    }

    public function stocks(): View
    {
        return view('reports.stocks', [
            'items' => Item::with('category')->orderBy('item_name')->paginate(15),
        ]);
    }

    public function exportStockIns(Request $request)
    {
        $rows = $this->stockInQuery($request)->get()->flatMap(fn ($stockIn) => $stockIn->details->map(fn ($detail) => [
            $stockIn->transaction_number,
            $stockIn->transaction_date->format('Y-m-d'),
            $stockIn->supplier->name,
            $detail->item->item_name,
            $detail->qty,
            $stockIn->status,
        ]));

        return $this->csv('laporan-barang-masuk.csv', ['Nomor', 'Tanggal', 'Supplier', 'Barang', 'Qty', 'Status'], $rows);
    }

    public function exportStockOuts(Request $request)
    {
        $rows = $this->stockOutQuery($request)->get()->flatMap(fn ($stockOut) => $stockOut->details->map(fn ($detail) => [
            $stockOut->transaction_number,
            $stockOut->transaction_date->format('Y-m-d'),
            $detail->item->item_name,
            $detail->qty,
            $stockOut->destination,
            $stockOut->status,
        ]));

        return $this->csv('laporan-barang-keluar.csv', ['Nomor', 'Tanggal', 'Barang', 'Qty', 'Tujuan', 'Status'], $rows);
    }

    public function exportStocks()
    {
        $rows = Item::with('category')->orderBy('item_name')->get()->map(fn ($item) => [
            $item->item_code,
            $item->item_name,
            $item->category->name,
            $item->current_stock,
            $item->minimum_stock,
            $item->stock_status,
        ]);

        return $this->csv('laporan-stok.csv', ['Kode', 'Nama Barang', 'Kategori', 'Stok', 'Minimum', 'Status'], $rows);
    }

    private function stockInQuery(Request $request)
    {
        return StockIn::with(['supplier', 'details.item'])
            ->when($request->filled('start_date'), fn ($query) => $query->whereDate('transaction_date', '>=', $request->input('start_date')))
            ->when($request->filled('end_date'), fn ($query) => $query->whereDate('transaction_date', '<=', $request->input('end_date')))
            ->when($request->filled('supplier_id'), fn ($query) => $query->where('supplier_id', $request->input('supplier_id')))
            ->latest();
    }

    private function stockOutQuery(Request $request)
    {
        return StockOut::with(['details.item'])
            ->when($request->filled('start_date'), fn ($query) => $query->whereDate('transaction_date', '>=', $request->input('start_date')))
            ->when($request->filled('end_date'), fn ($query) => $query->whereDate('transaction_date', '<=', $request->input('end_date')))
            ->when($request->filled('item_id'), fn ($query) => $query->whereHas('details', fn ($detailQuery) => $detailQuery->where('item_id', $request->input('item_id'))))
            ->latest();
    }

    private function csv(string $filename, array $headers, $rows)
    {
        $callback = function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        };

        return Response::streamDownload($callback, $filename, ['Content-Type' => 'text/csv']);
    }
}

