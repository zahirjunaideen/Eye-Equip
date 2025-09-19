<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemPrescription;
use App\Models\OrderItemFeature;
use Illuminate\Support\Facades\DB;


class CustomerOrderController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        // Get latest 5 orders of this user
        $orders = Order::where('user_id', $userId)
                   ->latest()
                   ->take(5)
                   ->get();
         $lastOrderDate = $orders->max('created_at');          // find the latest date

         $totalOrders = Order::where('user_id', Auth::id())->count();
         return view('customer.dashboard', compact('orders', 'lastOrderDate','totalOrders'));
    }

    // public function createOrder($type = null)
    // {
    //     return view('customer.create');

    //     $type = $request->query('type'); // Read from URL param
    //     return view('customer.create', compact('type'));
    // }

    public function createOrder(Request $request)
    {
        $type = $request->query('type') ?? '';
        return view('customer.create', compact('type'));
    }

    function normalizeFloat($value)
    {
        return is_numeric($value) ? number_format((float) $value, 2, '.', '') : null;
    }

    // public function submitOrder(Request $request)
    // {
    //     // Validate basic fields first
    //     $request->validate([
    //         'optical_name' => 'nullable|string',
    //         'order_date' => 'nullable|date',
    //         'patient_name' => 'nullable|string',
    //         'balance_lab' => 'nullable|string',
    //         'items' => 'required|array|min:1',
    //     ]);

    //     // Create main order (without order_number / optical_ref_no at order level)
    //     $order = Order::create([
    //         'user_id' => Auth::id(),
    //         'optical_name' => $request->optical_name,
    //         'order_date' => $request->order_date ?? date('Y-m-d'),
    //         'patient_name' => $request->patient_name,
    //         'balance_lab' => $request->balance_lab,
    //     ]);

    //     // Loop through lens items
    //     foreach ($request->items as $itemData) {
    //         $orderItem = OrderItem::create([
    //             'order_id' => $order->id,
    //             'lens_type' => $itemData['lens_type'] ?? null,
    //             'material' => $itemData['material'] ?? null,
    //             'lens_name' => $itemData['lens_name'] ?? null,
    //             'order_number' => $itemData['order_number'] ?? null,
    //             'optician_ref_no' => $itemData['optician_ref_no'] ?? null,
    //         ]);

    //         // Prescription handling (right + left)
    //         foreach (['R', 'L'] as $side) {
    //             if (!isset($itemData['prescriptions'][$side])) {
    //                 continue;
    //             }

    //             OrderItemPrescription::create([
    //                 'order_item_id' => $orderItem->id,
    //                 'side' => $side,
    //                 'sph' => $this->normalizeFloat($itemData['prescriptions'][$side]['sph'] ?? null),
    //                 'cyl' => $this->normalizeFloat($itemData['prescriptions'][$side]['cyl'] ?? null),
    //                 'axis' => $this->normalizeFloat($itemData['prescriptions'][$side]['axis'] ?? null),
    //                 'add_value' => $itemData['prescriptions'][$side]['add_value'] ?? null,
    //                 'prism' => $itemData['prescriptions'][$side]['prism'] ?? null,
    //                 'qty' => $itemData['prescriptions'][$side]['qty'] ?? null,
    //                 'pd' => $itemData['prescriptions'][$side]['pd'] ?? null,
    //                 'stock' => isset($itemData['prescriptions'][$side]['stock']) ? 1 : 0,
    //             ]);
    //         }

    //         // Handle optional feature data
    //         OrderItemFeature::create([
    //             'order_item_id' => $orderItem->id,
    //             'coating' => $itemData['coating'] ?? null,
    //             'tint_color' => $itemData['tint_color'] ?? null,
    //             'additional_info' => $itemData['additional_info'] ?? null,
    //         ]);
    //     }

    //     return redirect()->route('customer.orders')->with('success', 'Order submitted successfully!');
    // }

    public function submitOrder(Request $request)
    {
        // Validate basic fields
        $request->validate([
            'optical_name' => 'nullable|string',
            'order_date' => 'nullable|date',
            'patient_name' => 'nullable|string',
            'balance_lab' => 'nullable|string',
            'items' => 'required|array|min:1',
        ]);

        // Create main order
        $order = Order::create([
            'user_id' => Auth::id(),
            'optical_name' => $request->optical_name,
            'order_date' => $request->order_date ?? date('Y-m-d'),
            'patient_name' => $request->patient_name,
            'balance_lab' => $request->balance_lab,
        ]);

        // Handle order items
        foreach ($request->items as $itemData) {
            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'lens_type' => $itemData['lens_type'] ?? null,
                'material' => $itemData['material'] ?? null,
                'lens_name' => $itemData['lens_name'] ?? null,
                'order_number' => $itemData['order_number'] ?? null,
                'optician_ref_no' => $itemData['optician_ref_no'] ?? null,
            ]);

            // Handle prescriptions
            foreach (['R', 'L'] as $side) {
                if (!isset($itemData['prescriptions'][$side]))
                    continue;

                OrderItemPrescription::create([
                    'order_item_id' => $orderItem->id,
                    'side' => $side,
                    'sph' => $this->normalizeFloat($itemData['prescriptions'][$side]['sph'] ?? null),
                    'cyl' => $this->normalizeFloat($itemData['prescriptions'][$side]['cyl'] ?? null),
                    'axis' => $this->normalizeFloat($itemData['prescriptions'][$side]['axis'] ?? null),
                    'add_value' => $itemData['prescriptions'][$side]['add_value'] ?? null,
                    'prism' => $itemData['prescriptions'][$side]['prism'] ?? null,
                    'qty' => $itemData['prescriptions'][$side]['qty'] ?? null,
                    'pd' => $itemData['prescriptions'][$side]['pd'] ?? null,
                    'stock' => isset($itemData['prescriptions'][$side]['stock']) ? 1 : 0,
                ]);
            }

            // Optional features
            OrderItemFeature::create([
                'order_item_id' => $orderItem->id,
                'coating' => $itemData['coating'] ?? null,
                'tint_color' => $itemData['tint_color'] ?? null,
                'additional_info' => $itemData['additional_info'] ?? null,
            ]);
        }

        // Load items for email
        $order->load('items');

        // Build HTML email
        $message = "
    <html>
    <head><title>New Order Submitted</title></head>
    <body style='font-family: Arial, sans-serif; font-size: 14px; color: #333;'>
        <h2 style='color: #006699;'>New Order Submitted</h2>
        <p><strong>Order ID:</strong> {$order->id}</p>
        <p><strong>Optical Name:</strong> {$order->optical_name}</p>
        <p><strong>Patient Name:</strong> {$order->patient_name}</p>
        <p><strong>Submitted By (User ID):</strong> {$order->user_id}</p>
        <p><strong>Order Date:</strong> {$order->order_date}</p>

        <h3 style='margin-top: 20px;'>Lens Items</h3>
        <table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%;'>
            <thead style='background-color: #f0f0f0;'>
                <tr>
                    <th>#</th>
                    <th>Lens Type</th>
                    <th>Material</th>
                    <th>Lens Name</th>
                    <th>Order Number</th>
                    <th>Optician Ref No</th>
                </tr>
            </thead>
            <tbody>";

        $i = 1;
        foreach ($order->items as $item) {
            $message .= "<tr>
            <td>{$i}</td>
            <td>{$item->lens_type}</td>
            <td>{$item->material}</td>
            <td>{$item->lens_name}</td>
            <td>{$item->order_number}</td>
            <td>{$item->optician_ref_no}</td>
        </tr>";
            $i++;
        }

        $message .= "
            </tbody>
        </table>

        <p style='margin-top: 30px;'>Thank you,<br><strong>Eye-Equip Ordering Portal</strong></p>
    </body>
    </html>
    ";

        // Send email
        $to = 'sales@eye-equip.com';
        $subject = "New Order Submitted - #{$order->id}";
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: Eye-Equip Ordering Portal <no-reply@eye-equip.com>\r\n";

        @mail($to, $subject, $message, $headers);

        return redirect()->route('customer.orders')->with('success', 'Order submitted successfully!');
    }

    // public function destroy($id)
    // {
    //     $item = OrderItem::findOrFail($id);
    //     $item->delete(); // You may also want to delete prescriptions and features
    //     return back()->with('success', 'Order deleted.');
    // }

    public function destroy($id)
    {
        $order = Order::with('items.prescriptions', 'items.feature')->findOrFail($id);

        DB::beginTransaction();

        try {
            // Loop through each order item
            foreach ($order->items as $item) {
                // Delete prescriptions
                foreach ($item->prescriptions as $prescription) {
                    $prescription->delete();
                }

                // Delete feature if exists
                if ($item->feature) {
                    $item->feature->delete();
                }

                // Delete the item itself
                $item->delete();
            }

            // Finally delete the order
            $order->delete();

            DB::commit();
            return back()->with('success', 'Order and all related data deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Delete failed. ' . $e->getMessage()]);
        }
    }

    public function pastOrders(Request $request)
    {
           
        Order::where('status', 'Pending')
            ->where('created_at', '<=', now()->subMinutes(15))
            ->update(['status' => 'Processing']);

        Order::where('status', 'Processing')
            ->where('created_at', '<=', now()->subMinutes(30))
            ->update(['status' => 'Ready']);

        Order::where('status', 'Ready')
            ->where('created_at', '<=', now()->subMinutes(60))
            ->update(['status' => 'Shipped']);

        Order::where('status', 'Shipped')
            ->where('created_at', '<=', now()->subMinutes(120))
            ->update(['status' => 'Completed']);


        $query = Order::with(['items.prescriptions', 'items.feature'])
            ->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%$search%")
                    ->orWhereHas('items', function ($q2) use ($search) {
                        $q2->where('order_number', 'like', "%$search%");
                    });
            });
        }

        $orders = $query->latest()->paginate(5);

        return view('customer.orders', compact('orders'));
    }

    public function edit($id)
    {
        $item = OrderItem::with(['prescriptions', 'feature'])->findOrFail($id);
        return view('customer.edit-order', compact('item'));
    }


    public function update(Request $request, $itemId)
    {
        $orderItem = OrderItem::with(['prescriptions', 'feature'])->findOrFail($itemId);

        $validated = $request->validate([
            'lens_type' => 'required|string',
            'material' => 'nullable|string',
            'lens_name' => 'nullable|string',
            'optician_ref_no' => 'nullable|string',
            'prescriptions.R.sph' => 'nullable|numeric',
            'prescriptions.R.cyl' => 'nullable|numeric',
            'prescriptions.R.axis' => 'nullable|numeric',
            'prescriptions.R.add_value' => 'nullable|numeric',
            'prescriptions.R.prism' => 'nullable|numeric',
            'prescriptions.R.qty' => 'nullable|numeric',
            'prescriptions.R.pd' => 'nullable|numeric',
            'prescriptions.L.sph' => 'nullable|numeric',
            'prescriptions.L.cyl' => 'nullable|numeric',
            'prescriptions.L.axis' => 'nullable|numeric',
            'prescriptions.L.add_value' => 'nullable|numeric',
            'prescriptions.L.prism' => 'nullable|numeric',
            'prescriptions.L.qty' => 'nullable|numeric',
            'prescriptions.L.pd' => 'nullable|numeric',
            'coating' => 'nullable|string',
            'tint_color' => 'nullable|string',
            'additional_info' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // Update order item
            $orderItem->update([
                'lens_type' => $request->lens_type,
                'material' => $request->material,
                'lens_name' => $request->lens_name,
                'optician_ref_no' => $request->optician_ref_no,
            ]);

            // Update prescriptions (R & L)
            foreach (['R', 'L'] as $side) {
                $input = $request->input("prescriptions.$side");
                if (!$input)
                    continue;

                $prescription = $orderItem->prescriptions->where('side', $side)->first();

                if ($prescription) {
                    $prescription->update([
                        'sph' => $input['sph'] ?? null,
                        'cyl' => $input['cyl'] ?? null,
                        'axis' => $input['axis'] ?? null,
                        'add_value' => $input['add_value'] ?? null,
                        'prism' => $input['prism'] ?? null,
                        'qty' => $input['qty'] ?? null,
                        'pd' => $input['pd'] ?? null,
                        'stock' => isset($input['stock']) ? 1 : 0,
                    ]);
                }
            }

            // Update feature (create if missing)
            $feature = $orderItem->feature;
            if ($feature) {
                $feature->update([
                    'coating' => $request->coating,
                    'tint_color' => $request->tint_color,
                    'additional_info' => $request->additional_info,
                ]);
            } else {
                OrderItemFeature::create([
                    'order_item_id' => $orderItem->id,
                    'coating' => $request->coating,
                    'tint_color' => $request->tint_color,
                    'additional_info' => $request->additional_info,
                ]);
            }

            DB::commit();
            return redirect()->route('customer.orders')->with('success', 'Order updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Update failed. ' . $e->getMessage()]);
        }
    }
}