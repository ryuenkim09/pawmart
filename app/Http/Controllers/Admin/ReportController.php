<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class ReportController extends Controller
{
    /**
     * Basic sales report (all time)
     */
    public function sales()
    {
        $total = Order::sum('total');
        $count = Order::count();
        return view('admin.reports.sales', compact('total','count'));
    }

    /**
     * Sales grouped by a given date range (daily, monthly, yearly)
     * this could be 'daily', 'monthly', 'yearly'
     */
    public function salesByRange($range)
    {
        $query = Order::selectRaw('DATE(created_at) as date, sum(total) as amount')
            ->groupBy('date');

        if ($range === 'monthly') {
            $query = Order::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, sum(total) as amount')
                ->groupBy('year','month');
        } elseif ($range === 'yearly') {
            $query = Order::selectRaw('YEAR(created_at) as year, sum(total) as amount')
                ->groupBy('year');
        }

        $data = $query->get();
        return view('admin.reports.sales_range', compact('data','range'));
    }
}
