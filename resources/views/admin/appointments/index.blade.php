<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Appointments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Filters -->
                    <div class="flex flex-col md:flex-row justify-between mb-4 gap-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.appointments.index', ['status' => 'all']) }}" class="px-4 py-2 text-sm rounded {{ request('status') == 'all' || !request('status') ? 'bg-gold-500 text-white' : 'bg-gray-200 text-gray-700' }}">All</a>
                            <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="px-4 py-2 text-sm rounded {{ request('status') == 'pending' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }}">Pending</a>
                            <a href="{{ route('admin.appointments.index', ['status' => 'confirmed']) }}" class="px-4 py-2 text-sm rounded {{ request('status') == 'confirmed' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700' }}">Confirmed</a>
                        </div>
                        <div class="flex gap-2">
                           <!-- Date Filter can go here -->
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full leading-normal">
                            <thead>
                                <tr>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Client
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Service
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Staff
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Time
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $app)
                                <tr>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <p class="text-gray-900 font-bold whitespace-no-wrap">{{ $app->client->name ?? 'Unknown' }}</p>
                                        <p class="text-xs text-gray-500">{{ $app->client->phone ?? ($app->client->email ?? 'N/A') }}</p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">{{ $app->service->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $app->service->duration_minutes }} mins / ${{ $app->service->price }}</p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">{{ $app->staff->user->name ?? 'Any Style' }}</p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">{{ \Carbon\Carbon::parse($app->appointment_time)->format('M d, Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($app->appointment_time)->format('h:i A') }}</p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <span class="relative inline-block px-3 py-1 font-semibold leading-tight
                                            {{ $app->status === 'confirmed' ? 'text-green-900' : '' }}
                                            {{ $app->status === 'pending' ? 'text-blue-900' : '' }}
                                            {{ $app->status === 'cancelled' ? 'text-red-900' : '' }}
                                            {{ $app->status === 'completed' ? 'text-gray-900' : '' }}">
                                            <span aria-hidden="true" class="absolute inset-0 opacity-50 rounded-full
                                                {{ $app->status === 'confirmed' ? 'bg-green-200' : '' }}
                                                {{ $app->status === 'pending' ? 'bg-blue-200' : '' }}
                                                {{ $app->status === 'cancelled' ? 'bg-red-200' : '' }}
                                                {{ $app->status === 'completed' ? 'bg-gray-200' : '' }}"></span>
                                            <span class="relative uppercase text-xs tracking-wider">{{ $app->status }}</span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                        <div class="flex items-center space-x-2">
                                            @if($app->status !== 'confirmed')
                                            <form action="{{ route('admin.appointments.update', $app) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" class="text-green-600 hover:text-green-900 text-xs uppercase font-bold" title="Confirm">Confirm</button>
                                            </form>
                                            @endif
                                            
                                            @if($app->status !== 'cancelled')
                                            <form action="{{ route('admin.appointments.update', $app) }}" method="POST" onsubmit="return confirm('Cancel this appointment?');">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-xs uppercase font-bold" title="Cancel">Cancel</button>
                                            </form>
                                            @endif

                                            @if($app->status == 'completed' || $app->status == 'confirmed')
                                                <a href="{{ route('admin.payments.create', ['appointment_id' => $app->id]) }}" class="text-gold-600 hover:text-gold-900 text-xs uppercase font-bold ml-2" title="Record Payment">
                                                    Pay
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $appointments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
