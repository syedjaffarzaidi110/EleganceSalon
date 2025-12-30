<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-gradient-to-br from-luxury-black to-zinc-900 overflow-hidden shadow-xl sm:rounded-lg border border-zinc-800 relative group">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-gray-400 text-sm uppercase tracking-widest font-semibold">Total Bookings</h3>
                            <div class="p-2 bg-zinc-800 rounded-lg text-gold-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                        <div class="flex items-baseline">
                            <p class="text-3xl font-bold text-white">1,450</p>
                            <span class="ml-2 text-green-500 text-sm font-semibold">+12%</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-gradient-to-br from-luxury-black to-zinc-900 overflow-hidden shadow-xl sm:rounded-lg border border-zinc-800 relative group">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-gray-400 text-sm uppercase tracking-widest font-semibold">Revenue</h3>
                            <div class="p-2 bg-zinc-800 rounded-lg text-gold-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="flex items-baseline">
                            <p class="text-3xl font-bold text-white">$125,500</p>
                            <span class="ml-2 text-green-500 text-sm font-semibold">+8%</span>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-gradient-to-br from-luxury-black to-zinc-900 overflow-hidden shadow-xl sm:rounded-lg border border-zinc-800 relative group">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-gray-400 text-sm uppercase tracking-widest font-semibold">New Clients</h3>
                            <div class="p-2 bg-zinc-800 rounded-lg text-gold-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                        </div>
                        <div class="flex items-baseline">
                            <p class="text-3xl font-bold text-white">320</p>
                            <span class="ml-2 text-green-500 text-sm font-semibold">+20%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Monthly Revenue</h3>
                    <div class="relative h-80 w-full">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js Integration -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        // Gradient for Chart
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(204, 154, 31, 0.5)'); // Gold 500
        gradient.addColorStop(1, 'rgba(204, 154, 31, 0)');

        const myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                datasets: [{
                    label: 'Revenue ($)',
                    data: [12000, 35000, 31000, 58000, 54000, 72000, 66000, 95000],
                    backgroundColor: gradient,
                    borderColor: '#CC9A1F', // Gold 500
                    borderWidth: 2,
                    tension: 0.4, // Smooth curve
                    fill: true,
                    pointBackgroundColor: '#F5EED9',
                    pointBorderColor: '#CC9A1F',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>
