<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Financial Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Key Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                    <p class="text-gray-500 uppercase tracking-widest text-xs font-bold mb-2">Total Revenue</p>
                    <h3 class="text-4xl font-serif text-gold-600 font-bold">${{ number_format($totalRevenue, 2) }}</h3>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center">
                    <p class="text-gray-500 uppercase tracking-widest text-xs font-bold mb-2">This Month</p>
                    <h3 class="text-4xl font-serif text-green-600 font-bold">${{ number_format($monthlyRevenue, 2) }}</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Popular Services -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-gray-700 mb-4 border-b pb-2">Most Popular Services</h3>
                    <ul>
                        @foreach($popularServices as $service)
                            <li class="flex justify-between py-2 border-b border-gray-100 last:border-0">
                                <span class="text-gray-600">{{ $service->name }}</span>
                                <span class="font-bold text-gray-800">{{ $service->appointments_count }} bookings</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Top Staff -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-gray-700 mb-4 border-b pb-2">Top Performing Staff (Completed)</h3>
                    <ul>
                        @foreach($topStaff as $staff)
                            <li class="flex justify-between py-2 border-b border-gray-100 last:border-0">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-gray-200 mr-3 overflow-hidden">
                                         <img src="{{ $staff->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($staff->user->name) }}" class="w-full h-full object-cover">
                                    </div>
                                    <span class="text-gray-600">{{ $staff->user->name ?? 'Staff' }}</span>
                                </div>
                                <span class="font-bold text-green-600">{{ $staff->appointments_count }} completed</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-gray-700 mb-4 border-b pb-2">Recent Payments</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="text-gray-500 uppercase tracking-wider text-xs border-b">
                                <th class="pb-3 text-left">ID</th>
                                <th class="pb-3 text-left">Client</th>
                                <th class="pb-3 text-left">Amount</th>
                                <th class="pb-3 text-left">Method</th>
                                <th class="pb-3 text-left">Date</th>
                                <th class="pb-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPayments as $payment)
                            <tr class="border-b last:border-0 hover:bg-gray-50">
                                <td class="py-3 font-mono text-gray-500">#{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3 font-bold text-gray-700">{{ $payment->appointment->client->name ?? 'Guest' }}</td>
                                <td class="py-3 text-green-600 font-bold">${{ number_format($payment->amount, 2) }}</td>
                                <td class="py-3 capitalize text-gray-600">{{ str_replace('_', ' ', $payment->method) }}</td>
                                <td class="py-3 text-gray-500">{{ $payment->created_at->format('M d, h:i A') }}</td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="text-blue-500 hover:underline">Invoice</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
