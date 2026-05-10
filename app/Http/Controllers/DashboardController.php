<?php

namespace App\Http\Controllers;

use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $salesData = Sale::selectRaw("
            SUM(amount) as total,
            strftime('%m', sale_date) as month
        ")
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // If no data, prevent empty chart
        if ($salesData->isEmpty()) {
            $labels = ['No Data'];
            $data = [0];
        } else {
            $labels = $salesData->pluck('month')->map(function ($month) {
                return date("F", mktime(0, 0, 0, (int)$month, 1));
            });

            $data = $salesData->pluck('total')->map(function ($value) {
                return (float) $value;
            });
        }

        return view('dashboard', compact('labels', 'data'));
    }
}