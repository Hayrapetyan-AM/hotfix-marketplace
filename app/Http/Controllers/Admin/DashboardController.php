<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Project;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'projects' => Project::count(),
            'orders' => Order::count(),
            'revenue' => Order::where('status', \App\Enums\OrderStatus::Completed)->sum('amount'),
            'users' => User::count(),
        ];

        $recentOrders = Order::with(['user', 'project'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
