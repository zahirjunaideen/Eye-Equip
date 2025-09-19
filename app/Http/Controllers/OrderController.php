<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemPrescription;
use App\Models\OrderItemFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create()
    {
        return view('orders.create');
    }


    function normalizeFloat($value)
    {
        return is_numeric($value) ? number_format((float) $value, 2, '.', '') : null;
    }

    public function store(Request $request)
    {
        // Validate Order Header
        $request->validate([
            'optical_name' => 'required|string',
            'branch' => 'nullable|string',
            'order_date' => 'required|date',
            'patient_name' => 'nullable|string',
            'balance_lab' => 'nullable|string',
            'items' => 'required|array|min:1',
        ]);

        // Create Order (excluding order_number, optician_ref_no)
        $order = Order::create([
            'user_id' => Auth::id(),
            'optical_name' => $request->optical_name,
            'branch' => ucfirst($request->branch),
            'order_date' => $request->order_date,
            'patient_name' => $request->patient_name,
            'balance_lab' => $request->balance_lab,
        ]);

        // Handle Multiple Items
        foreach ($request->items as $item) {
            // Create Order Item (with item-level order number and ref no)
            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'material' => $item['material'] ?? null,
                'lens_type' => $item['lens_type'] ?? null,
                'lens_name' => $item['lens_name'] ?? null,
                'order_number' => $item['order_number'] ?? null,
                'optician_ref_no' => $item['optician_ref_no'] ?? null,
            ]);

            // Prescriptions (Right & Left)
            foreach (['R', 'L'] as $side) {
                if (!isset($item['prescriptions'][$side]))
                    continue;

                $prescription = $item['prescriptions'][$side];
                OrderItemPrescription::create([
                    'order_item_id' => $orderItem->id,
                    'side' => $side,
                    'sph' => $this->normalizeFloat($itemData['prescriptions'][$side]['sph'] ?? null),
                    'cyl' => $this->normalizeFloat($itemData['prescriptions'][$side]['cyl'] ?? null),
                    'axis' => $this->normalizeFloat($itemData['prescriptions'][$side]['axis'] ?? null),
                    'add_value' => $prescription['add_value'] ?? null,
                    'prism' => $prescription['prism'] ?? null,
                    'qty' => $prescription['qty'] ?? null,
                    'pd' => $prescription['pd'] ?? null,
                    'stock' => isset($prescription['stock']) ? 1 : 0,
                ]);
            }

            // Features
            OrderItemFeature::create([
                'order_item_id' => $orderItem->id,
                'coating' => $item['coating'] ?? null,
                'tint_color' => $item['tint_color'] ?? null,
                'additional_info' => $item['additional_info'] ?? null,
            ]);
        }

        return redirect()->route('orders.create')->with('success', 'Order saved successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:50',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated successfully.');
    }

    public function nextStatus(Order $order)
    {
        $statuses = ['Pending', 'Processing', 'Ready', 'Shipped', 'Completed', 'Cancelled'];
        $currentIndex = array_search($order->status, $statuses);

        if ($currentIndex !== false && $currentIndex < count($statuses) - 1) {
            // only update if 15 mins passed
            if ($order->updated_at->lte(now()->subMinutes(15))) {
                $order->status = $statuses[$currentIndex + 1];
                $order->save();
            }
        }

        return response()->json(['status' => $order->status]);
    }

    public function notifications()
    {
        $orders = Order::latest()->take(5)->get();
        return view('customer.dashboard', compact('orders'));
    }



}