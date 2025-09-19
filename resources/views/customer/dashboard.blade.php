<x-app-layout>
    <div class="container mx-auto px-4 py-8 max-w-7xl space-y-8">
        <!-- Welcome -->
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Welcome, {{ Auth::user()->name }}!</h1>

        <!-- Quick Product Links -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('customer.orders.create', ['type' => 'STOCK']) }}"
            class="flex flex-col justify-center items-center bg-blue-600 text-white p-5 rounded-xl shadow hover:bg-blue-600 transition min-h-[100px]">
                <span class="text-xl font-semibold p-3">STOCK LENSES</span>
                <span class="text-lg mt-2 pb-3">Stock: 70</span>
            </a>

            <a href="{{ route('customer.orders.create', ['type' => 'RX']) }}"
            class="flex flex-col justify-center items-center bg-green-600 text-white p-5 rounded-xl shadow hover:bg-indigo-600 transition min-h-[100px]">
                <span class="text-xl font-semibold p-3">RX LENSES</span>
                <span class="text-lg mt-2 pb-3">Stock: 15</span>
            </a>

            <a href="{{ route('customer.orders.create', ['type' => 'SPINEL']) }}"
            class="flex flex-col justify-center items-center bg-yellow-500 text-white p-5 rounded-xl shadow hover:bg-purple-600 transition min-h-[100px]">
                <span class="text-xl font-semibold p-3">SPINEL LENSES</span>
                <span class="text-lg mt-2 pb-3">Stock: 55</span>
            </a>
        </div>


        <div class="mb-12"></div>
        {{-- Bottom section --}}
        <div class="flex flex-wrap gap-4 mb-4">
    {{-- Notification box --}}
    <div class="w-3/4 border border-gray-100 p-4 rounded bg-white">
        <div class="font-semibold mb-2">Notification</div>
         <ul class="list-disc list-inside text-gray-700">
        @foreach($orders as $order)
        @foreach($order->items as $index => $item)
            <li>Your order {{ $item->optician_ref_no }} is {{ $order->status }}</li>
        @endforeach
        @endforeachs

    </ul>
    </div>

    <div class="mr-4"></div>

    {{-- Right side: Last Order Date + Total Orders --}}
    <div class="flex flex-col w-1/4 gap-4 y-4">
        <div class="border border-gray-100 p-4 rounded bg-white">
        <p class="text-gray-500">Last Order Date</p>
        <p class="text-2xl font-bold text-indigo-600 px-8">
            {{ $lastOrderDate ? $lastOrderDate->format('Y-m-d') : 'N/A' }}
        </p>
    </div>


        <div class="border border-gray-100 p-4 rounded bg-white">
            <p class="text-gray-500">Total Orders</p>
            <p class="text-2xl font-bold text-purple-600 px-8">{{ $totalOrders }}</p>
        </div>
    </div>
</div>

    </div>

    <script>
    function refreshNotifications() {
        fetch('/customer/notifications')
            .then(res => res.text())
            .then(html => {
                document.getElementById('notification-list').innerHTML = html;
            });
    }

    // refresh every 15 mins
    setInterval(refreshNotifications, 900000);
</script>

</x-app-layout>