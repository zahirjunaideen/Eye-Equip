<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OrderManagementController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        //$orders = Order::with(['user', 'lensInfo', 'prescriptions', 'feature'])->latest()->paginate(10);
        $orders = Order::with(['user', 'items', 'lensInfo', 'prescriptions', 'feature'])
               ->latest()
               ->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $order->load([
            'items.prescriptions',
            'items.feature',
            'lensInfo',
            'prescriptions',
            'feature',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function createOrder()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $customers = User::where('role', 'customer')->get();

        // This view should exist at: resources/views/admin/orders/create.blade.php
        return view('orders.create', compact('customers'));
    }



    // public function updateStatus(Request $request, $id)
    // {
    //     $request->validate([
    //         'status' => 'required|string|max:50',
    //     ]);

    //     $order = Order::findOrFail($id);
    //     $order->status = $request->status;
    //     $order->save();

    //     return back()->with('success', 'Order status updated successfully.');
    // }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:50',
        ]);
    
        $order = Order::with('items')->findOrFail($id);
        $order->status = $request->status;
        $order->save();
    
        // Get first item's order_number (assuming one exists)
        $orderNumber = $order->items->first()->order_number ?? 'N/A';
    
        // Email info
        $to = $order->user->email ?? 'amaanazkar@gmail.com';
        $subject = "Order #{$orderNumber} Status Update from Eye-Equip";
        $message = "
            <html>
            <head>
                <title>Order Status Update</title>
            </head>
            <body style=\"font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;\">
                <div style=\"background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\">
                    <h2 style=\"color: #1d4ed8;\">Order Status Update</h2>
                    <p>Dear <strong>{$order->user->name}</strong>,</p>
                    <p>Your order <strong style=\"color: #2563eb;\">#{$orderNumber}</strong> has been updated.</p>
                    <p><strong>Status:</strong> <span style=\"color: #16a34a;\">{$order->status}</span></p>
                    <hr style=\"margin: 20px 0;\">
                    <p style=\"font-size: 14px; color: #555;\">Thank you for shopping with us!<br>
                    <strong>Eye-Equip Ordering Portal</strong></p>
                </div>
            </body>
            </html>
        ";

        // Headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: Eye-Equip Ordering Portal <no-reply@eye-equip.com>" . "\r\n";

        // Send it
        @mail($to, $subject, $message, $headers);
    
        return back()->with('success', 'Order status updated and email notification sent.');
    }
}