<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', '=', 'customer')->count();
        $totalItems = OrderItem::count();

        return view('admin.dashboard', compact('totalOrders', 'totalCustomers', 'totalItems'));
    }
}