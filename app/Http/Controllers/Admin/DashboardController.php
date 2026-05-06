<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'customers_total'  => Customer::count(),
            'customers_active' => Customer::where('status', 'active')->count(),
            'orders_pending'   => Order::where('status', 'pending')->count(),
        ];

        $pendingOrders = Order::with(['customer', 'bonus'])
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $recentOrders = Order::with(['customer', 'bonus'])
            ->whereNotIn('status', ['pending'])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingOrders', 'recentOrders'));
    }
}
