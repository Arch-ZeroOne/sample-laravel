<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- Scrollable wrapper (if needed) -->
    <div class="overflow-y-auto" style="height: calc(100vh - 4rem);">
        <div class="p-6 space-y-6">

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Total Vehicles --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">Total Vehicles</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalVehicles) }}</p>
                    <p class="text-xs text-gray-400 mt-2">Registered in system</p>
                </div>

                {{-- Parking Slots --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">Total Slots</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($totalSlots) }}</p>
                    <p class="text-xs text-green-500 mt-2">{{ $availableSlots }} available</p>
                </div>

                {{-- Active Tickets --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-yellow-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 5v2m0 4v2m0 4v2M5 5h14M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">Active Tickets</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($activeTickets) }}</p>
                    <p class="text-xs text-yellow-500 mt-2">Currently parked</p>
                </div>

                {{-- Total Revenue --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-purple-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mb-1">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-800">₱{{ number_format($totalRevenue, 2) }}</p>
                    <p class="text-xs text-gray-400 mt-2">Today: ₱{{ number_format($todayRevenue, 2) }}</p>
                </div>

            </div>

            {{-- Charts --}}
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                {{-- Revenue Chart --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4">Monthly Revenue</h3>
                    <canvas id="revenueChart" height="200"></canvas>
                </div>

                {{-- Tickets Chart --}}
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4">Monthly Tickets Created</h3>
                    <canvas id="ticketsChart" height="200"></canvas>
                </div>
            </div>

            {{-- Recent Tickets Table --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-semibold text-gray-800">Recent Tickets</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-xs text-gray-400 border-b border-gray-100">
                                <th class="pb-3 font-medium">ID</th>
                                <th class="pb-3 font-medium">Vehicle</th>
                                <th class="pb-3 font-medium">Slot</th>
                                <th class="pb-3 font-medium">Entry Time</th>
                                <th class="pb-3 font-medium">Exit Time</th>
                                <th class="pb-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recentTickets as $ticket)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-3 text-gray-500">#{{ $ticket->id }}</td>
                                    <td class="py-3 font-medium text-gray-800">{{ $ticket->plate_number }}</td>
                                    <td class="py-3 text-gray-600">{{ $ticket->slot_number }}</td>
                                    <td class="py-3 text-gray-500">
                                        {{ \Carbon\Carbon::parse($ticket->entry_time)->format('M d, H:i') }}</td>
                                    <td class="py-3 text-gray-500">
                                        {{ $ticket->exit_time ? \Carbon\Carbon::parse($ticket->exit_time)->format('M d, H:i') : '—' }}
                                    </td>
                                    <td class="py-3">
                                        @php
                                            $statusClass = match ($ticket->status) {
                                                'active' => 'bg-green-100 text-green-600',
                                                'completed' => 'bg-blue-100 text-blue-600',
                                                'cancelled' => 'bg-red-100 text-red-500',
                                                default => 'bg-gray-100 text-gray-500',
                                            };
                                        @endphp
                                        <span
                                            class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">{{ ucfirst($ticket->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-400">No recent tickets.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Payments Table --}}
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-semibold text-gray-800">Recent Payments</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-xs text-gray-400 border-b border-gray-100">
                                <th class="pb-3 font-medium">ID</th>
                                <th class="pb-3 font-medium">Vehicle</th>
                                <th class="pb-3 font-medium">Amount</th>
                                <th class="pb-3 font-medium">Method</th>
                                <th class="pb-3 font-medium">Payment Time</th>
                                <th class="pb-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recentPayments as $payment)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-3 text-gray-500">#{{ $payment->id }}</td>
                                    <td class="py-3 font-medium text-gray-800">{{ $payment->plate_number }}</td>
                                    <td class="py-3 font-semibold text-gray-800">
                                        ₱{{ number_format($payment->amount, 2) }}</td>
                                    <td class="py-3 text-gray-500 capitalize">{{ $payment->payment_method }}</td>
                                    <td class="py-3 text-gray-500">
                                        {{ \Carbon\Carbon::parse($payment->payment_time)->format('M d, H:i') }}</td>
                                    <td class="py-3">
                                        @php
                                            $statusClass = match ($payment->status) {
                                                'completed' => 'bg-green-100 text-green-600',
                                                'pending' => 'bg-yellow-100 text-yellow-600',
                                                'cancelled' => 'bg-red-100 text-red-500',
                                                default => 'bg-gray-100 text-gray-500',
                                            };
                                        @endphp
                                        <span
                                            class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">{{ ucfirst($payment->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-400">No recent payments.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js Script --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Revenue (PHP)',
                    data: {!! json_encode($revenueData) !!},
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#8b5cf6',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `₱${ctx.raw.toFixed(2)}`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (val) => '₱' + val
                        }
                    }
                }
            }
        });

        // Tickets Chart
        const ticketsCtx = document.getElementById('ticketsChart').getContext('2d');
        new Chart(ticketsCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Tickets Created',
                    data: {!! json_encode($ticketData) !!},
                    backgroundColor: '#3b82f6',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }
            }
        });
    </script>
</x-app-layout>
