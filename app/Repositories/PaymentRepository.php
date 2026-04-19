<?php

namespace App\Repositories;

use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PaymentRepository
{
    public function getRecentPayments($limit = 10)
    {
        return Payment::with('user', 'subscription.plan')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getMonthlyRevenue()
    {
        return Payment::whereMonth('payment_date', Carbon::now()->month)
            ->whereYear('payment_date', Carbon::now()->year)
            ->sum('amount');
    }

    public function getDailyRevenue()
    {
        return Payment::where('payment_date', Carbon::now()->toDateString())
            ->sum('amount');
    }

    public function getRevenueDataForChart()
    {
        // Last 7 days revenue
        return Payment::select(DB::raw('DATE(payment_date) as date'), DB::raw('SUM(amount) as total'))
            ->where('payment_date', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}
