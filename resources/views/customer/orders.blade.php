<x-app-layout>
    <div class="container mx-auto px-4 py-8 max-w-6xl">
        <h2 class="text-xl font-bold mb-4">Past Orders</h2>

        @if($orders->isEmpty())
            <p>No orders found.</p>
        @else
            <div class="overflow-x-auto">
                <form method="GET" action="{{ route('customer.orders') }}" class="mb-4 flex justify-end">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by Order No, Patient Name..."
                        class="border border-gray-300 rounded px-3 py-1 text-sm w-64">
                    <button type="submit" class="ml-2 px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                        Search
                    </button>
                </form>
                {{-- Top pagination --}}
                <div class="mb-4">
                    {{ $orders->links() }}
                </div>
                <table id="orders-table" class="min-w-full bg-white rounded-lg shadow">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2">Order No</th>
                            <th class="border px-4 py-2">Ref No</th>
                            <th class="border px-4 py-2">Lens Type</th>
                            <th class="border px-4 py-2">Prescription</th>
                            <th class="border px-4 py-2">Quantity</th>
                            <th class="border px-4 py-2">Order Date</th>
                            <th class="border px-4 py-2">Status</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            @foreach($order->items as $index => $item)
                                <tr data-order-id="{{ $order->id }}">
                                    <td class="border px-4 py-2">
                                        <span>{{ $item->order_number ?? 'N/A' }}</span>
                                    </td>                                    
                                    <td class="border px-4 py-2">{{ $item->optician_ref_no ?? 'N/A' }}</td>
                                    <td class="border px-4 py-2">{{ ucfirst($item->lens_type) }}</td>
                                    <td class="border px-4 py-2">
                                        @php $rp = $item->prescriptions->where('side', 'R')->first(); @endphp
                                        @if($rp)
                                            SPH: {{ $rp->sph }}<br>CYL: {{ $rp->cyl }}<br>AXIS: {{ $rp->axis }}
                                        @else N/A @endif
                                    </td>
                                    <td class="border px-4 py-2">{{ $rp->qty ?? 'N/A' }}</td>
                                    <td class="border px-4 py-2">{{ $order->created_at->format('Y-m-d') }}</td>
                                    <td class="border px-4 py-2 status-cell" data-order-id="{{ $order->id }}">{{ ucfirst($order->status ?? 'Pending') }}</td>
                                    <td class="border px-4 py-2">
                                        <button type="button" onclick="toggleRow('details-{{ $order->id }}-{{ $index }}')"
                                            class="bg-blue-500 hover:bg-blue-700 text-white text-sm px-3 py-1 rounded">
                                            View
                                        </button>
                                    </td>
                                </tr>
                                <tr id="details-{{ $order->id }}-{{ $index }}" class="details-row hidden bg-gray-50">
                                    <td colspan="7" class="px-6 py-4">
                                        <h4 class="font-semibold text-blue-700 mb-2">Full Details</h4>
                                        @php
                                            $editable = \Carbon\Carbon::parse($item->created_at)->diffInMinutes(now()) <= 15;
                                        @endphp

                                        <div class="flex justify-end gap-2 mb-4">
                                            @if($editable)
                                                <a href="{{ route('customer.orders.edit', $item->id) }}"
                                                    class="bg-yellow-500 hover:bg-yellow-600 text-sm text-white px-3 py-1 rounded">Edit</a>

                                                <form action="{{ route('customer.orders.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this order?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="bg-red-500 hover:bg-red-600 text-sm text-white px-3 py-1 rounded">Delete</button>
                                                </form>
                                            @else
                                                <span class="text-sm text-gray-500 italic">Edit/Delete disabled after 15 minutes</span>
                                            @endif
                                                
                                        </div>
                                        <p class="text-sm text-red-600 font-semibold text-right block">* Order cancellation available within 15 minutes</p>
                                        <p><strong>Order Number:</strong> {{ $item->order_number }}</p>
                                        <p><strong>Material:</strong> {{ $item->material }}</p>
                                        <p><strong>Lens Name:</strong> {{ $item->lens_name }}</p>
                                        <p><strong>Optician Ref No:</strong> {{ $item->optician_ref_no }}</p>

                                        <h5 class="font-semibold mt-4">Prescription</h5>
                                        <div class="grid grid-cols-2 gap-4">
                                            @foreach(['R', 'L'] as $side)
                                                @php $p = $item->prescriptions->where('side', $side)->first(); @endphp
                                                <div>
                                                    <strong>Side {{ $side }}</strong><br>
                                                    @if($p)
                                                        SPH: {{ $p->sph }}, CYL: {{ $p->cyl }}, AXIS: {{ $p->axis }},
                                                        ADD: {{ $p->add_value }}, PRISM: {{ $p->prism }},
                                                        QTY: {{ $p->qty }}, PD: {{ $p->pd }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        @php $features = $item->feature; @endphp
                                        @if($features)
                                            <h5 class="font-semibold mt-4">Additional Features</h5>
                                            <p><strong>Coating:</strong> {{ $features->coating }}</p>
                                            <p><strong>Tint Color:</strong> {{ $features->tint_color }}</p>
                                            <p><strong>Additional Info:</strong> {{ $features->additional_info }}</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>

                {{-- Top pagination --}}
                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        @endif
    </div>

    <script>
       

        function toggleRow(id, badgeId = null) {
            const row = document.getElementById(id);
            row.classList.toggle('hidden');
            if(badgeId) removeBadge(badgeId);
        }

        const statuses = ['Pending', 'Processing', 'Ready', 'Shipped', 'Completed', 'Cancelled']; 

    function updateStatusInDB(orderId, cell) {
        fetch(`/orders/${orderId}/next-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            cell.innerText = data.status;
        });
    }

    function autoUpdateStatus() {
        const statusCells = document.querySelectorAll('.status-cell');

        statusCells.forEach(cell => {
            const orderId = cell.dataset.orderId;
            updateStatusInDB(orderId, cell);
        });
    }

    setInterval(autoUpdateStatus, 900000);
        

       
    </script>
</x-app-layout>