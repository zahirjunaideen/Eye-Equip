<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Data Overview') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <!-- Quick Summary Report Section -->
         <div class="bg-white rounded-lg shadow p-6 mb-12">
                <h3 class="text-xl font-semibold text-blue-700 mb-0">Quick Summary Report</h3>
                <p class="text-sm text-gray-600 mt-0 mb-6">Generate quick summaries of export data.</p>

                <!-- Grid layout:3 columns on large screens, stacked on small -->
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                 <!-- Daily Report -->
                  <div class="relative bg-white rounded-lg shadow p-4 text-center max-w-xs mx-auto flex flex-col items-center"
                  style="border-left: 6px solid #2563eb;">
                 <div class="flex justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                 class="h-5 w-5 text-blue-600" 
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 
                                      002-2V7a2 2 0 00-2-2H5a2 2 0 
                                      00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    <h4 class="text-lg font-semibold text-blue-700 mb-2">Daily Report</h4>
                    <p class="text-gray-700 font-medium mb-3">
                           Total: <span class="text-blue-800 font-bold">{{ $dailyTotal }}</span>
                    </p>
                    <button onclick="window.location='{{ route('admin.exports.pdf', 'daily') }}'" 
                     class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700">
                        Generate Report
                    </button>
                  </div>

                        <!-- Weekly Report -->
                         <div class="relative bg-white rounded-lg shadow p-4 text-center max-w-xs mx-auto flex flex-col items-center"
                         style="border-left: 6px solid #16a34a;a">
                            <div class="flex justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                 class="h-5 w-5 text-green-600" 
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M3 4a1 1 0 011-1h2a1 1 0 
                                      011 1v16a1 1 0 01-1 1H4a1 1 0 
                                      01-1-1V4zM9 4a1 1 0 011-1h2a1 1 0 
                                      011 1v16a1 1 0 01-1 1h-2a1 1 0 
                                      01-1-1V4zM15 4a1 1 0 011-1h2a1 1 0 
                                      011 1v16a1 1 0 01-1 1h-2a1 1 0 
                                      01-1-1V4z" />
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-green-700 mb-2">Weekly Report</h4>
                        <p class="text-gray-700 font-medium mb-3">
                           Total: <span class="text-green-800 font-bold">{{ $weeklyTotal }}</span>
                        </p>
                            <button onclick="window.location='{{ route('admin.exports.pdf', 'weekly') }}'" 
                             class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700">
                                Generate Report
                            </button>
                         </div>

                         <!-- Monthly Report -->
                           <div class="relative bg-white rounded-lg shadow p-4 text-center max-w-xs mx-auto flex flex-col items-center"
                         style="border-left: 6px solid #eab308;a">
                             <div class="flex justify-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                 class="h-5 w-5 text-yellow-500" 
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 
                                      002-2V7a2 2 0 00-2-2H5a2 2 0 
                                      00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h4 class="text-lg font-semibold text-yellow-600 mb-2">Monthly Report</h4>
                        <p class="text-gray-700 font-medium mb-3">
                            Total: <span class="text-yellow-700 font-bold">{{ $monthlyTotal }}</span>
                        </p>
                        <button onclick="window.location='{{ route('admin.exports.pdf', 'monthly') }}'"     
                         class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700">
                                Generate Report
                            </button>
                         </div>
                 </div>
         </div>

         <!-- Check Status Section -->
          <div class="bg-white rounded-lg shadow p-6 mt-10">
                <h3 class="text-xl font-semibold text-blue-700 mb-4">Check Status</h3>

                <div class="mb-4">
                    <form action="{{ route('admin.exports.index') }}" method="GET">
                    <select name='status' id='status' class="w-full border rounded p-2" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="Pending" @if(request('status')=='Pending') selected @endif>Pending</option>
                    <option value="Processing" @if(request('status')=='Processing') selected @endif>Processing</option>
                    <option value="Ready" @if(request('status')=='Ready') selected @endif>Ready</option>
                    <option value="Shipped" @if(request('status')=='Shipped') selected @endif>Shipped</option>
                    <option value="Completed" @if(request('status')=='Completed') selected @endif>Completed</option>
                    <option value="Cancelled" @if(request('status')=='Cancelled') selected @endif>Cancelled</option>
                    </select>
                    </form>
                </div>

                <div>
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-4 py-2 text-left">Optical Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Ref No</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                 @foreach($order->items as $item)
                            <tr>
                                <td class="border border-gray-300 px-4 py-2 text-left">{{  $order->optical_name }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-left">{{  $item->optician_ref_no }}</td>
                                <td class="border border-gray-300 px-4 py-2 text-left">{{ $order->status }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $order->created_at->format('d-m-Y') }}</td>
                            </tr>
                            
                             @endforeach
                             @empty
                            <tr>
                                <td colspan="4" class="text-center border border-gray-300 py-4">No records found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
          </div>
        </div>
    </div>
</x-app-layout>
                                                            