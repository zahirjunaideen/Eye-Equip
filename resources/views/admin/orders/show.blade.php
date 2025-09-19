<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }}
        </h2>
    </x-slot>

                <div class="py-10 bg-gray-100 min-h-screen">
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                        <div class="bg-white p-6 shadow rounded">
                            <div id="order-{{ $order->id }}">
                <div class="flex justify-between mb-4">
                    <button onclick="printSection()"
                        class="mb-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Print Order
                    </button>
                    <button onclick="deleteOrder({{ $order->id }})" 
    class="mb-4 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
    Delete
</button>
                </div>    
                <div id="printable">
                    {{-- Order Info --}}
                    <h3 class="font-bold text-lg mb-4 text-blue-700">Order Info</h3>
                    <ul class="mb-6 text-gray-700">
                        <li><strong>Order No:</strong> {{ $order->items->first()->order_number ?? 'N/A' }}</li>
                        <li><strong>Ref No:</strong>{{ $order->items->first()->optician_ref_no ?? 'N/A' }}</li>
                        <li><strong>Branch:</strong>{{ $order->branch ?? 'N/A' }}</li>
                        <li><strong>Optical Name:</strong> {{ $order->optical_name }}</li>
                        <li><strong>Order Placed By:</strong> {{ $order->patient_name }}</li>
                        <li><strong>Order Date:</strong> {{ $order->order_date }}</li>
                    </ul>

                    {{-- Now check if multi-item structure exists --}}
                    @if($order->items->count())
                        {{-- NEW MULTI-ITEM FORMAT --}}
                        @foreach($order->items as $index => $item)
                            <div class="p-4 mb-8 bg-gray-50 rounded-lg shadow-inner">
                                <h3 class="font-bold text-blue-600 mb-4">Lens Set {{ $index + 1 }}</h3>

                                {{-- Lens Info --}}
                                <div class="grid grid-cols-3 gap-4 mb-6">
                                    <div><strong>Material:</strong> {{ $item->material }}</div>
                                    <div><strong>Type:</strong> {{ $item->lens_type }}</div>
                                    <div><strong>Lens Name:</strong> {{ $item->lens_name }}</div>
                                </div>

                                {{-- Prescriptions --}}
                                <h4 class="font-semibold text-lg mb-2 text-blue-500">Prescription</h4>
                                <div class="grid grid-cols-2 gap-4">
                                    @foreach($item->prescriptions as $prescription)
                                        <div class="p-3 border rounded bg-white">
                                            <h5 class="font-semibold mb-2">Side {{ $prescription->side }}</h5>
                                            <ul class="text-sm text-gray-600 space-y-1">
                                                <li>SPH: {{ $prescription->sph > 0 ? '+' . number_format($prescription->sph, 2) : number_format($prescription->sph, 2) }}</li>
                                                <li>CYL: {{ $prescription->cyl > 0 ? '+' . number_format($prescription->cyl, 2) : number_format($prescription->cyl, 2) }}</li>
                                                <li>AXIS: {{ $prescription->axis ?? '-' }}</li>
                                                <li>ADD: {{ $prescription->add_value > 0 ? '+' . number_format($prescription->add_value, 2) : number_format($prescription->add_value, 2) }}</li>
                                                <li>PRISM: {{ $prescription->prism > 0 ? '+' . number_format($prescription->prism, 2) : number_format($prescription->prism, 2) }}</li>
                                                <li>QTY: {{ $prescription->qty > 0 ? '+' . number_format($prescription->qty, 2) : number_format($prescription->qty, 2) }}</li>
                                                <li>Stock: {{ $prescription->stock ? 'Yes' : 'No' }}</li>
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Features --}}
                                <h4 class="font-semibold text-lg mt-6 mb-2 text-blue-500">Additional Features</h4>
                                <div class="grid grid-cols-3 gap-4">
                                    <div><strong>Coating:</strong> {{ $item->feature?->coating ?? 'N/A' }}</div>
                                    <div><strong>Tint Color:</strong> {{ $item->feature?->tint_color ?? 'N/A' }}</div>
                                    <div><strong>Additional Info:</strong> {{ $item->feature?->additional_info ?? 'N/A' }}</div>
                                </div>
                            </div>
                        @endforeach

                    @else
                        {{-- OLD FORMAT (for legacy orders) --}}
                        <div class="p-4 mb-8 bg-gray-50 rounded-lg shadow-inner">
                            <h3 class="font-bold text-blue-600 mb-4">Legacy Lens Order</h3>

                            {{-- Lens Info --}}
                            <div class="grid grid-cols-3 gap-4 mb-6">
                                <div><strong>Material:</strong> {{ $order->lensInfo->material ?? '-' }}</div>
                                <div><strong>Type:</strong> {{ $order->lensInfo->lens_type ?? '-' }}</div>
                                <div><strong>Lens Name:</strong> {{ $order->lensInfo->lens_name ?? '-' }}</div>
                            </div>

                            {{-- Prescriptions --}}
                            <h4 class="font-semibold text-lg mb-2 text-blue-500">Prescription</h4>
                            <div class="grid grid-cols-2 gap-4">
                                @foreach($order->prescriptions as $prescription)
                                    <div class="p-3 border rounded bg-white">
                                        <h5 class="font-semibold mb-2">Side {{ $prescription->side }}</h5>
                                        <ul class="text-sm text-gray-600 space-y-1">
                                            <li>SPH: {{ $prescription->sph > 0 ? '+' . number_format($prescription->sph, 2) : number_format($prescription->sph, 2) }}</li>
                                            <li>CYL: {{ $prescription->cyl > 0 ? '+' . number_format($prescription->cyl, 2) : number_format($prescription->cyl, 2) }}</li>
                                            <li>AXIS: {{ $prescription->axis ?? '-' }}</li>
                                            <li>ADD: {{ $prescription->add_value > 0 ? '+' . number_format($prescription->add_value, 2) : number_format($prescription->add_value, 2) }}</li>
                                            <li>PRISM: {{ $prescription->prism > 0 ? '+' . number_format($prescription->prism, 2) : number_format($prescription->prism, 2) }}</li>
                                            <li>QTY: {{ $prescription->qty > 0 ? '+' . number_format($prescription->qty, 2) : number_format($prescription->qty, 2) }}</li>
                                            <li>Stock: {{ $prescription->stock ? 'Yes' : 'No' }}</li>
                                        </ul>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Features --}}
                            <h4 class="font-semibold text-lg mt-6 mb-2 text-blue-500">Additional Features</h4>
                            <div class="grid grid-cols-3 gap-4">
                                <div><strong>Coating:</strong> {{ $order->feature->coating ?? '-' }}</div>
                                <div><strong>Tint Color:</strong> {{ $order->feature->tint_color ?? '-' }}</div>
                                <div><strong>Additional Info:</strong> {{ $order->feature->additional_info ?? '-' }}</div>
                            </div>
                        </div>
                    @endif
                </div>
                <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}" class="mb-6">
                    @csrf
                    @method('PUT')

                    <label class="block mb-1 font-semibold text-gray-700">Order Status</label>
                    <select name="status" class="w-full max-w-xs border rounded px-3 py-2">
                        @foreach(['Pending', 'Processing', 'Ready', 'Shipped', 'Completed', 'Cancelled'] as $option)
                            <option value="{{ $option }}" {{ $order->status === $option ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="mt-3 inline-block bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function printSection() {
            const printContents = document.getElementById('printable').innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload(); // restore JS behavior
        }
        
      function deleteOrder(orderId) {
    if (!confirm('Remove this order from the list?')) return;
    

    let deletedOrders = JSON.parse(sessionStorage.getItem('deletedOrders') || '[]');
    if (!deletedOrders.includes(orderId)) {
        deletedOrders.push(orderId);
        sessionStorage.setItem('deletedOrders', JSON.stringify(deletedOrders));
    }
    
  
     window.location.href = "/admin/orders";
}


    </script>
</x-app-layout>