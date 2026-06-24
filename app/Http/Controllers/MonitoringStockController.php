<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\View\View;

class MonitoringStockController extends Controller
{
    public function __invoke(): View
    {
        return view('monitoring.index', [
            'items' => Item::with('category')->orderBy('item_name')->paginate(15),
        ]);
    }
}

