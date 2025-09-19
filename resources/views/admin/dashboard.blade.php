<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Metrics --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded shadow text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ $totalOrders }}</div>
                    <div class="mt-2 text-gray-600">Total Orders</div>
                </div>
                <div class="bg-white p-6 rounded shadow text-center">
                    <div class="text-3xl font-bold text-green-600">{{ $totalCustomers }}</div>
                    <div class="mt-2 text-gray-600">Total Customers</div>
                </div>
                <div class="bg-white p-6 rounded shadow text-center">
                    <div class="text-3xl font-bold text-purple-600">{{ $totalItems }}</div>
                    <div class="mt-2 text-gray-600">Total Lens Sets</div>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold mb-4 text-blue-700">Quick Actions</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <a href="{{ route('orders.create') }}"
                        class="block p-4 bg-blue-600 text-white rounded text-center shadow hover:bg-blue-700 transition">
                        + New Order
                    </a>
                    <a href="{{ route('admin.orders') }}"
                        class="block p-4 bg-green-600 text-white rounded text-center shadow hover:bg-green-700 transition">
                        View Orders
                    </a>
                    <a href="{{ route('admin.exports.index') }}"
                        class="block p-4 bg-yellow-500 text-white rounded text-center shadow hover:bg-yellow-600 transition">
                        Export Data
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>