<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Order') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <form method="POST" action="{{ route('orders.store') }}" id="orderForm">@csrf

            <div class="max-w-6xl mx-auto space-y-6">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Basic Information --}}
                <div class="bg-white rounded shadow p-6">
                    <h3 class="text-lg font-semibold mb-4 text-blue-700">Basic Information</h3>
                    <div class="grid grid-cols-3 gap-4">

                        {{-- Optical Name (auto-filled with logged in user name) --}}
                        <div>
                            <label>Optical Name</label>
                            <input name="optical_name" class="w-full border rounded p-2 bg-gray-100" readonly
                                value="{{ Auth::user()->name }}">
                        </div>

                        <div>
                            <label>Order Date</label>
                            <input type="date" name="order_date" value="{{ date('Y-m-d') }}"
                                class="w-full border rounded p-2">
                        </div>

                        <div>
                            <label>Order Placed by</label>
                            <input name="patient_name" class="w-full border rounded p-2">
                        </div>

                        <div>
                            <label>Lens Type</label>
                            <select name="balance_lab" id="lens-type-global" class="w-full border rounded p-2" required>
                                <option value="">-- Select Lens Type --</option>
                                <option value="STOCK LENSES">STOCK LENSES</option>
                                <option value="RX LENSES">RX LENSES</option>
                                <option value="SPINEL LENSES">SPINEL LENSES</option>
                            </select>
                        </div>

                        <div>
                            <label>Branch</label>
                            <input name="branch" class="w-full border rounded p-2">
                
                        </div>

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

                <!-- <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded text-lg shadow">
                        Submit Order
                    </button>
                </div> -->

                <div class="flex justify-end">
                    <button type="button" onclick="openReviewModal()"
                        class="bg-blue-600 text-white px-8 py-3 rounded text-lg shadow">
                        Review & Submit
                    </button>
                </div>

            </div>
        </form>
    </div>

    <!-- Review Modal -->
    <div id="reviewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white w-full max-w-4xl rounded-lg shadow-lg p-6 relative max-h-[90vh] overflow-y-auto">
            <h3 class="text-xl font-semibold mb-4 text-blue-700">Review Your Order</h3>
            <div id="reviewContent" class="space-y-4 text-sm"></div>

            <div class="mt-6 flex justify-between">
                <button onclick="closeReviewModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button onclick="document.getElementById('orderForm').submit()"
                    class="px-6 py-2 bg-green-600 text-white rounded">Confirm & Submit</button>
            </div>
        </div>
    </div>

    {{-- Javascript --}}
    <script>
        let itemCount = 0;

        function addItem() {
            const container = document.getElementById('items-container');
            const orderNumber = `ORD-${Date.now()}-${itemCount}`;
            const html = `
        <div class="p-4 bg-gray-50 rounded shadow relative" id="item-${itemCount}">
        
            
            <div class="grid grid-cols-3 gap-4 mb-2">
                <div><label>Order Number</label><input name="items[${itemCount}][order_number]" value="${orderNumber}" readonly class="w-full border rounded p-2 bg-gray-100"></div>
                <div><label>Optician Ref No</label><input name="items[${itemCount}][optician_ref_no]" class="w-full border rounded p-2"></div>
            </div>

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label>Material</label>
                    <select name="items[${itemCount}][material]" class="w-full border rounded p-2">
                        <option value="Plastic">Plastic</option>
                        <option value="Glass">Glass</option>
                        <option value="Polycarbonate">Polycarbonate</option>
                    </select>
                </div>
                <div>
                    <label>Type</label>
                    <select name="items[${itemCount}][lens_type]" class="lens-type w-full border rounded p-2">
                        <option value="Single Vision">Single Vision</option>
                        <option value="Progressive Balance View">Progressive Balance View</option>
                        <option value="Progressive Flexi Focus">Progressive Flexi Focus</option>
                        <option value="Progressive Innosight">Progressive Innosight</option>
                        <option value="Myopia">Myopia</option>
                    </select>
                </div>
                <div>
                    <label>Lens Name</label>
                    <select name="items[${itemCount}][lens_name]" class="w-full border rounded p-2">
                        <option value="UC">UC</option>
                        <option value="HMC">HMC</option>
                        <option value="Photogrey HMC">Photogrey HMC</option>
                        <option value="Blue Cut">Blue Cut</option>
                        <option value="Blue Cut Photogrey HMC">Blue Cut Photogrey HMC</option>
                    </select>
                </div>
            </div>

            <h4 class="text-blue-600 font-semibold mb-2">Prescription</h4>
            <div class="grid grid-cols-2 gap-4">
                ${['R', 'L'].map(side => `
                    <div class="p-3 bg-white rounded border">
                        <h5 class="font-semibold mb-2">Side ${side}</h5>
                        <div class="grid grid-cols-3 gap-2 text-sm">
                            <div><label>SPH</label><input name="items[${itemCount}][prescriptions][${side}][sph]" type="number" step="0.25" class="w-full border rounded p-1"></div>
                            <div><label>CYL</label><input name="items[${itemCount}][prescriptions][${side}][cyl]" type="number" step="0.25" class="w-full border rounded p-1"></div>
                            <div><label>AXIS</label><input name="items[${itemCount}][prescriptions][${side}][axis]" type="number" step="0.1" class="w-full border rounded p-1"></div>
                            <div><label>ADD</label><input name="items[${itemCount}][prescriptions][${side}][add_value]" type="number" step="0.25" class="w-full border rounded p-1"></div>
                            <div><label>PRISM</label><input name="items[${itemCount}][prescriptions][${side}][prism]" type="number" step="0.25" class="w-full border rounded p-1"></div>
                            <div><label>QTY</label><input name="items[${itemCount}][prescriptions][${side}][qty]" type="number" step="0.5" class="w-full border rounded p-1"></div>
                            <div><label>PD</label><input name="items[${itemCount}][prescriptions][${side}][pd]" type="number" step="0.1" class="w-full border rounded p-1"></div>
                            <div class="col-span-3"><label><input type="checkbox" name="items[${itemCount}][prescriptions][${side}][stock]"> Stock</label></div>
                        </div>
                    </div>
                `).join('')}
            </div>

            <h4 class="text-blue-600 font-semibold mt-4 mb-2">Additional Features</h4>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label>Coating</label>
                    <select name="items[${itemCount}][coating]" class="w-full border rounded p-2">
                        <option>Uncoat</option>
                        <option>Hard Coat</option>
                        <option>HMC Purple</option>
                        <option>HMC Green</option>
                        <option>HMC Satin Green</option>
                        <option>HMC Satin Blue</option>
                        <option>Bluegard</option>
                    </select>
                </div>
                <div>
                    <label>Tinting Color</label>
                    <input name="items[${itemCount}][tint_color]" class="w-full border rounded p-2">
                </div>
                <div>
                    <label>Additional Information</label>
                    <textarea name="items[${itemCount}][additional_info]" class="w-full border rounded p-2"></textarea>
                </div>
            </div>

            <button type="button"
                onclick="removeItem(${itemCount})"
                class=" top-2 bottom-2 right-2 z-10 text-red-500 hover:text-red-700 text-sm font-medium flex items-center space-x-1">
                <span class="text-lg">✖</span>
                <span>Remove</span>
            </button>
        </div>`;
            container.insertAdjacentHTML('beforeend', html);
            itemCount++;
            restrictLensTypes(); // enforce spinel restrictions after new item added
        }

        function removeItem(id) {
            document.getElementById(`item-${id}`).remove();
        }

        function restrictLensTypes() {
            const selectedType = document.getElementById('lens-type-global').value;
            const isSpinel = selectedType === "SPINEL LENSES";
            document.querySelectorAll('.lens-type').forEach(select => {
                select.querySelectorAll('option').forEach(opt => {
                    if (['Bifocal', 'Flattop'].includes(opt.value)) {
                        opt.disabled = isSpinel;
                    }
                });
            });
        }
        document.getElementById('lens-type-global').addEventListener('change', restrictLensTypes);
        window.addEventListener('DOMContentLoaded', restrictLensTypes); // apply on page load

        function openReviewModal() {
            const branch = document.querySelector('[name="branch"]')?.value || '-';
            const items = document.querySelectorAll('[id^="item-"]');
            let html = '';

            items.forEach((item, index) => {
                const orderNumber = item.querySelector(`[name^="items"][name*="[order_number]"]`)?.value || '-';
                const opticianRefNo = item.querySelector(`[name^="items"][name*="[optician_ref_no]"]`)?.value || '-';
                const material = item.querySelector(`[name^="items"][name*="[material]"]`)?.value || '-';
                const lensType = item.querySelector(`[name^="items"][name*="[lens_type]"]`)?.value || '-';
                const lensName = item.querySelector(`[name^="items"][name*="[lens_name]"]`)?.value || '-';

                html += `<div class="border rounded p-4">
            <h4 class="text-md font-semibold mb-2 text-gray-700">Lens Set ${index + 1}</h4>
            <p><strong>Order No:</strong> ${orderNumber}</p>
            <p><strong>Ref No:</strong> ${opticianRefNo}</p>
            <p><strong>Branch:</strong> ${branch}</p>
            <p><strong>Material:</strong> ${material}</p>
            <p><strong>Lens Type:</strong> ${lensType}</p>
            <p><strong>Lens Name:</strong> ${lensName}</p>`;

                ['R', 'L'].forEach(side => {
                    const sph = item.querySelector(`[name*="[prescriptions][${side}][sph]"]`)?.value || '-';
                    const cyl = item.querySelector(`[name*="[prescriptions][${side}][cyl]"]`)?.value || '-';
                    const axis = item.querySelector(`[name*="[prescriptions][${side}][axis]"]`)?.value || '-';
                    const addVal = item.querySelector(`[name*="[prescriptions][${side}][add_value]"]`)?.value || '-';
                    const prism = item.querySelector(`[name*="[prescriptions][${side}][prism]"]`)?.value || '-';
                    const qty = item.querySelector(`[name*="[prescriptions][${side}][qty]"]`)?.value || '-';
                    const pd = item.querySelector(`[name*="[prescriptions][${side}][pd]"]`)?.value || '-';

                    html += `
            <div class="mt-2 ml-4 text-sm">
                <strong>Side ${side}</strong>
                <p>SPH: ${sph}, CYL: ${cyl}, AXIS: ${axis}, ADD: ${addVal}, PRISM: ${prism}, QTY: ${qty}, PD: ${pd}</p>
            </div>`;
                });

                const coating = item.querySelector(`[name^="items"][name*="[coating]"]`)?.value || '-';
                const tint = item.querySelector(`[name^="items"][name*="[tint_color]"]`)?.value || '-';
                const info = item.querySelector(`[name^="items"][name*="[additional_info]"]`)?.value || '-';

                html += `<p class="mt-2"><strong>Coating:</strong> ${coating}, <strong>Tint:</strong> ${tint}, <strong>Info:</strong> ${info}</p></div>`;
            });

            document.getElementById('reviewContent').innerHTML = html;
            document.getElementById('reviewModal').classList.remove('hidden');
            document.getElementById('reviewModal').classList.add('flex');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.remove('flex');
            document.getElementById('reviewModal').classList.add('hidden');
        }
    </script>
</x-app-layout>