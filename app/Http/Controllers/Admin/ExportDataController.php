<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use PDF;

class ExportDataController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');

        $orders = Order::when($status, function ($query, $status) {
            return $query->where('status', $status);
        })
        ->orderBy('orders.created_at', 'desc')
        ->with('items')
        ->get();
        

         $dailyTotal = Order::whereDate('created_at', now('Asia/Colombo')->toDateString())->count();
         $weeklyTotal = Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
         $monthlyTotal = Order::whereMonth('created_at', now()->month)->count();

         return view('admin.exports.index', compact('orders', 'status', 'dailyTotal', 'weeklyTotal', 'monthlyTotal'));
    }

    public function generatePdf($type) {
    if($type === 'daily') {
        $title = 'Daily Report';
        $orders = Order::with('items')
            ->whereDate('created_at', now('Asia/Colombo')->toDateString())
            ->get();
    } elseif($type === 'weekly') {
        $title = 'Weekly Report';
        $orders = Order::with('items')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->get();
    } elseif($type === 'monthly') {
        $title = 'Monthly Report';
        $orders = Order::with('items')
            ->whereMonth('created_at', now()->month)
            ->get();
    } else {
        abort(404, 'Invalid report type.');
    }

    $pdf = PDF::loadView('admin.exports.summary_pdf', compact('title', 'orders'))
        ->setPaper('a4', 'portrait'); 
    return $pdf->download(strtolower(str_replace(' ', '_', $title)) . '.pdf');
}

}
