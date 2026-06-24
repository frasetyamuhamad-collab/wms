<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $dashboardService): View
    {
        return view('dashboard', [
            'summary' => $dashboardService->summary(),
            'chart' => $dashboardService->monthlyChart(),
            'transactions' => $dashboardService->latestTransactions(),
        ]);
    }
}

