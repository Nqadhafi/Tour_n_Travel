<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * GET /api/admin/dashboard/stats
     * Return headline stats.
     */
    public function stats()
    {
        $today = Carbon::today();

        $totalRevenue = Order::whereIn('status', ['confirmed', 'processing', 'completed'])
            ->sum('paid_amount');

        $activePackages = Package::active()->count();

        $pendingBookings = Order::where('status', 'pending')->count();

        $arrivalsToday = Order::where('arrival_date', $today->toDateString())
            ->whereIn('status', ['confirmed', 'processing'])
            ->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'total_revenue'    => $totalRevenue,
                'active_packages'  => $activePackages,
                'pending_bookings' => $pendingBookings,
                'arrivals_today'   => $arrivalsToday,
            ]
        ]);
    }

    /**
     * GET /api/admin/dashboard/recent
     * Return recent 5-10 bookings.
     */
    public function recentBookings()
    {
        $recent = Order::with('items')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($o) {
                return [
                    'id'             => $o->id,
                    'order_code'     => $o->order_code,
                    'customer_name'  => $o->customer_name,
                    'status'         => $o->status,
                    'payment_status' => $o->payment_status,
                    'total_amount'   => $o->total_amount,
                    'created_at'     => $o->created_at->format('Y-m-d H:i'),
                    'package_names'  => $o->items->pluck('package_name')->map(fn($v) => is_array($v) ? ($v['en'] ?? '') : $v)->join(', ')
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $recent
        ]);
    }

    /**
     * GET /api/admin/dashboard/revenue
     * Return revenue data for chart (last 30 days).
     */
    public function revenue()
    {
        $startDate = Carbon::today()->subDays(29);
        $endDate   = Carbon::today();

        // Get total paid amount grouped by day
        $orders = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total_sales') // We can show potential or actual paid
            )
            ->whereIn('status', ['confirmed', 'processing', 'completed'])
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $chartData = [];
        $labels    = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateStr = $date->toDateString();
            $labels[] = $date->format('M d');
            $chartData[] = isset($orders[$dateStr]) ? $orders[$dateStr]->total_sales : 0;
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'labels' => $labels,
                'series' => $chartData
            ]
        ]);
    }
}
