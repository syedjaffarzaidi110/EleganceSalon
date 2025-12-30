<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Invoice') }} #INV-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-8 text-gray-900" id="invoice">
                    
                    <!-- Invoice Header -->
                    <div class="flex justify-between items-center mb-8 border-b pb-8">
                        <div>
                            <h1 class="font-serif text-4xl text-gold-500 font-bold tracking-wider mb-2">ELEGANCE</h1>
                            <p class="text-gray-500 text-sm">Luxury Salon Experience</p>
                        </div>
                        <div class="text-right">
                            <h3 class="text-xl font-bold text-gray-700">INVOICE</h3>
                            <p class="text-gray-500">Date: {{ $payment->created_at->format('M d, Y') }}</p>
                            <p class="text-gray-500">Invoice #: {{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>

                    <!-- Client Info -->
                    <div class="mb-8">
                        <h4 class="text-gray-600 font-bold uppercase text-xs mb-2">Bill To:</h4>
                        <p class="font-bold text-lg">{{ $payment->appointment->client->name }}</p>
                        <p class="text-gray-500">{{ $payment->appointment->client->email ?? 'No Email' }}</p>
                    </div>

                    <!-- Line Items -->
                    <table class="w-full mb-8">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="text-left py-2 text-gray-600 font-bold uppercase text-sm">Description</th>
                                <th class="text-right py-2 text-gray-600 font-bold uppercase text-sm">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-4 border-b border-gray-100">
                                    <p class="font-bold">{{ $payment->appointment->service->name }}</p>
                                    <p class="text-gray-500 text-sm">Service performed by {{ $payment->appointment->staff->user->name }}</p>
                                </td>
                                <td class="py-4 text-right border-b border-gray-100 font-bold">
                                    ${{ number_format($payment->amount, 2) }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="pt-4 text-right font-bold text-gray-700">Total</td>
                                <td class="pt-4 text-right font-bold text-xl text-gold-600">${{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Payment Info -->
                    <div class="bg-gray-50 p-4 rounded text-sm text-gray-600 mb-8">
                        <p><span class="font-bold">Payment Method:</span> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                        <p><span class="font-bold">Transaction Date:</span> {{ $payment->payment_date }}</p>
                    </div>

                    <!-- Footer -->
                    <div class="text-center text-gray-500 text-xs border-t pt-8">
                        <p>Thank you for choosing Elegance Salon.</p>
                        <p>123 Luxury Lane, Cityville | (555) 123-4567</p>
                    </div>

                </div>
                
                <!-- Print Button (Hidden in print) -->
                <div class="bg-gray-100 p-4 flex justify-end">
                    <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Print Invoice
                    </button>
                    <a href="{{ route('admin.appointments.index') }}" class="ml-4 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                        Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
