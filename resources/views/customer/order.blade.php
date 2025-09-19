<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Order') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto space-y-6">

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Basic Information --}}
            <div class="bg-white rounded shadow p-6">
                <h3 class="text-lg font-semibold mb-4 text-blue-700">Basic Information</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div><label>Optical Name</label><input name="optical_name" class="w-full border rounded p-2" form="orderForm"></div>
                    <div><label>Order Date</label><input type="date" name="order_date" value="{{ date('Y-m-d') }}" class="w-full border rounded p-2" form="orderForm"></div>
                    <div><label>Order Number</label><input name="order_number" class="w-full border rounded p-2" form="orderForm"></div>
                    <div><label>Optical Ref No</label><input name="optical_ref_no" class="w-full border rounded p-2" form="orderForm"></div>
                    <div><label>Patient Name</label><input name="patient_name" class="w-full border rounded p-2" form="orderForm"></div>
                    <div><label>Balance Lab</label><input name="balance_lab" class="w-full border rounded p-2" form="orderForm"></div>
                </div>
            </div>

            {{-- Lens Items --}}
            <div class="bg-white rounded shadow p-6">
                <h3 class="text-lg font-semibold mb-4 text-blue-700">Lens Items</h3>

                <div id="items-container" class="space-y-6"></div>

                <button type="button" onclick="addItem()" class="mt-4 bg-green-600 text-white px-4 py-2 rounded">
                    + Add Lens Set
                </button>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded text-lg shadow" form="orderForm">
                    Submit Order
                </button>
            </div>

        </div>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('customer.orders.submit') }}" id="orderForm">@csrf</form>

    {{-- Javascript --}}
    <script>
        let itemCount = 0;

        function addItem() {
            const container = document.getElementById('items-container');
            const html = `
            <div class="p-4 bg-gray-50 rounded shadow" id="item-${itemCount}">
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div>
                        <label>Material</label>
                        <select name="items[${itemCount}][material]" class="w-full border rounded p-2" form="orderForm">
                            <option value="Glass">Glass</option>
                            <option value="Organic">Organic</option>
                        </select>
                    </div>
                    <div>
                        <label>Type</label>
                        <select name="items[${itemCount}][lens_type]" class="w-full border rounded p-2" form="orderForm">
                            <option value="Single Vision">Single Vision</option>
                            <option value="Bifocal">Bifocal</option>
                            <option value="Progressive">Progressive</option>
                        </select>
                    </div>
                    <div>
                        <label>Lens Name</label>
                        <input name="items[${itemCount}][lens_name]" class="w-full border rounded p-2" form="orderForm">
                    </div>
                </div>

                <h4 class="text-blue-600 font-semibold mb-2">Prescription</h4>
                <div class="grid grid-cols-2 gap-4">
                    ${['R','L'].map(side => `
                        <div class="p-3 bg-white rounded border">
                            <h5 class="font-semibold mb-2">Side ${side}</h5>
                            <div class="grid grid-cols-3 gap-2 text-sm">
                                <div><label>SPH</label><input name="items[${itemCount}][prescriptions][${side}][sph]" type="number" step="0.25" class="w-full border rounded p-1" form="orderForm"></div>
                                <div><label>CYL</label><input name="items[${itemCount}][prescriptions][${side}][cyl]" type="number" step="0.25" class="w-full border rounded p-1" form="orderForm"></div>
                                <div><label>AXIS</label><input name="items[${itemCount}][prescriptions][${side}][axis]" type="number" class="w-full border rounded p-1" form="orderForm"></div>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            itemCount++;
        }
    </script>
</x-app-layout>