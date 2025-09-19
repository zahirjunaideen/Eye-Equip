<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('All Orders') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between mb-4">
                    <h3 class="text-xl font-semibold text-blue-700">Orders Management</h3>
                </div>

                        <div class="mb-3">
                            <label>Lens Type</label>
                            <select name="balance_lab" id="lens-type-global" class="w-full border rounded p-2" required>
                                <option value="">-- Select Lens Type --</option>
                                <option value="ALL">ALL</option>
                                <option value="STOCK LENSES">STOCK LENSES</option>
                                <option value="RX LENSES">RX LENSES</option>
                                <option value="SPINEL LENSES">SPINEL LENSES</option>
                            </select>                            
                        </div>

                <div class="overflow-x-auto">
                     
                    <table class="min-w-full border rounded-lg bg-white shadow-sm">
                        <thead>
                            
                            <tr class="bg-blue-50 text-blue-700 text-sm uppercase tracking-wider">
                                <th class="p-3 border-b">#</th>
                                <th class="p-3 border-b">Order No</th>
                                 <th class="p-3 border-b">Ref No</th>
                                <th class="p-3 border-b">Branch</th>
                                <th class="p-3 border-b">Optical Name</th>
                                <th class="p-3 border-b">User</th>
                                <th class="p-3 border-b">Order Date</th>
                                <th class="p-3 border-b text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-700">
                          @foreach ($orders as $order)
                @php
                    $lensTypes = $order->items->pluck('lens_type')->implode(',');
                @endphp
                <tr id="order-{{ $order->id }}" data-lens-type="{{ $lensTypes }}"  data-balance="{{ $order->balance_lab }}" class="hover:bg-gray-50 transition">
                <td class="p-3 border-b">{{ $loop->iteration }}</td>
                <td class="p-3 border-b font-medium">
                    @foreach($order->items as $item) 
                        {{ $item->order_number }}
                        @if($order->created_at->gt(now()->subMinutes(15)))
                            <span id="badge-{{ $order->id }}"
                                  class="bg-green-500 text-white text-xs font-bold rounded-full px-1 mr-3 cursor-pointer" 
                                  onclick="removeBadge('badge-{{ $order->id }}')">
                                New
                            </span>
                        @endif
                    @endforeach
                </td>
                                    <td class="p-3 border-b">{{ $order->items->first()->optician_ref_no ?? '' }}</td>
                                    <td class="p-3 border-b">{{ $order->branch }}</td>
                                    <td class="p-3 border-b">{{ $order->optical_name }}</td>
                                    <td class="p-3 border-b">{{ $order->user->name }}</td>
                                    <td class="p-3 border-b">{{ $order->order_date }}
                                        @if ($order->updated_at && $order->updated_at->gt($order->created_at))
                                            <div id="updatedTime" class="text-xs text-gray-500 mt-1 italic">
                                                Updated at: {{ $order->updated_at->format('Y-m-d') }} <br>
                                                {{ $order->updated_at->format('H:i:s A') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="p-3 border-b text-center">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="inline-block bg-blue-600 text-white px-4 py-1 rounded shadow hover:bg-blue-700 transition">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
     <script>
         function removeBadge(badgeId) {
            const badge = document.getElementById(badgeId);
            if (badge) badge.style.display= 'none';
        }

        function updateTime() {
            const now = new Date();
            const date = now.toISOString().split('T')[0]; 
            const time = now.toLocaleTimeString();
            document.getElementById('updatedTime').innerHTML = `Updated at: ${date} <br> ${time}`;
        }

        setInterval(updateTime, 1000);
        updateTime();

       document.addEventListener('DOMContentLoaded', function() {
    let deletedOrders = JSON.parse(sessionStorage.getItem('deletedOrders') || '[]');
    
    deletedOrders.forEach(function(orderId) {
        let row = document.getElementById('order-' + orderId);
        if (row) {
            row.remove();
        }
    });
    
   
    sessionStorage.removeItem('deletedOrders');

    document.getElementById('lens-type-global').addEventListener('change', function() {
    const selectedType = this.value;
    document.querySelectorAll('tbody tr').forEach(row => {
        const balance = row.dataset.balance; 
        row.style.display = (selectedType === 'ALL' || balance === selectedType) ? '' : 'none';
    });
});

});
    </script>
</x-app-layout>