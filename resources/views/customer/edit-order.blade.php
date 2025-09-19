<x-app-layout>
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <h2 class="text-xl font-bold mb-6">Edit Order Item</h2>

        {{-- Success/Errors --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('customer.orders.update', $item->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="bg-white rounded shadow p-6">
            {{-- Basic Fields --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-semibold">Lens Type</label>
                    <input type="text" name="lens_type" value="{{ old('lens_type', $item->lens_type) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Material</label>
                    <input type="text" name="material" value="{{ old('material', $item->material) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Lens Name</label>
                    <input type="text" name="lens_name" value="{{ old('lens_name', $item->lens_name) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Optician Ref No</label>
                    <input type="text" name="optician_ref_no" value="{{ old('optician_ref_no', $item->optician_ref_no) }}"
                        class="w-full border rounded px-3 py-2">
                </div>
            </div>
            </div>
            <div class="bg-white rounded shadow p-6">
            {{-- Prescription --}}
            <h3 class="text-lg font-semibold mt-6">Prescription (R & L)</h3>
            <div class="grid grid-cols-2 gap-6">
                @foreach(['R', 'L'] as $side)
                    @php $p = $item->prescriptions->where('side', $side)->first(); @endphp
                    <div>
                        <h4 class="font-semibold text-blue-600 mb-2">Side {{ $side }}</h4>
                        <input type="hidden" name="prescriptions[{{ $side }}][id]" value="{{ $p->id ?? '' }}">
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <div>
                                <label>SPH</label>
                                <input type="number" step="0.25" name="prescriptions[{{ $side }}][sph]" value="{{ old("prescriptions.$side.sph", $p->sph ?? '') }}"
                                    class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label>CYL</label>
                                <input type="number" step="0.25" name="prescriptions[{{ $side }}][cyl]" value="{{ old("prescriptions.$side.cyl", $p->cyl ?? '') }}"
                                    class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label>AXIS</label>
                                <input type="number" step="1" name="prescriptions[{{ $side }}][axis]" value="{{ old("prescriptions.$side.axis", $p->axis ?? '') }}"
                                    class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label>ADD</label>
                                <input type="number" step="0.25" name="prescriptions[{{ $side }}][add_value]" value="{{ old("prescriptions.$side.add_value", $p->add_value ?? '') }}"
                                    class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label>PRISM</label>
                                <input type="number" step="0.25" name="prescriptions[{{ $side }}][prism]" value="{{ old("prescriptions.$side.prism", $p->prism ?? '') }}"
                                    class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label>QTY</label>
                                <input type="number" step="1" name="prescriptions[{{ $side }}][qty]" value="{{ old("prescriptions.$side.qty", $p->qty ?? '') }}"
                                    class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label>PD</label>
                                <input type="number" step="0.1" name="prescriptions[{{ $side }}][pd]" value="{{ old("prescriptions.$side.pd", $p->pd ?? '') }}"
                                    class="w-full border rounded p-2">
                            </div>
                            <div class="col-span-2 mt-1">
                                <label>
                                    <input type="checkbox" name="prescriptions[{{ $side }}][stock]" {{ old("prescriptions.$side.stock", $p->stock ?? false) ? 'checked' : '' }}>
                                    Stock
                                </label>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Features --}}
            <h3 class="text-lg font-semibold mt-6">Additional Features</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label>Coating</label>
                    <input type="text" name="coating" class="w-full border rounded p-2"
                        value="{{ old('coating', $item->feature->coating ?? '') }}">
                </div>
                <div>
                    <label>Tint Color</label>
                    <input type="text" name="tint_color" class="w-full border rounded p-2"
                        value="{{ old('tint_color', $item->feature->tint_color ?? '') }}">
                </div>
                <div class="col-span-2">
                    <label>Additional Info</label>
                    <textarea name="additional_info" class="w-full border rounded p-2" rows="3">{{ old('additional_info', $item->feature->additional_info ?? '') }}</textarea>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-4 pt-6">
                <a href="{{ route('customer.orders') }}" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-sm rounded">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded">Update Order</button>
            </div>

            </div>
        </form>
    </div>
</x-app-layout>