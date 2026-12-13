<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard.index', [
            'revenue' => (float) Order::sum('total_amount'),
            'ordersCount' => Order::count(),
            'productsCount' => Product::count(),
            'clientsCount' => User::where('role', 'client')->count(),
            'recentOrders' => Order::with('user')->latest()->limit(5)->get(),
        ]);
    }
}
