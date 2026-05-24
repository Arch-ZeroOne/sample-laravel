<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Babao') }} - My Page</title>

    <!-- Fonts & Styles -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- DataTables & Bladewind -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css" />
    <link href="{{ asset('vendor/bladewind/css/animate.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('vendor/bladewind/css/bladewind-ui.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('vendor/bladewind/js/helpers.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
    <style>
        .filter-section {
            background: #f9fafb;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .refresh-btn {
            background: #4f46e5;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            cursor: pointer;
        }

        .refresh-btn:hover {
            background: #4338ca;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-100">

    <div class="min-h-screen">
        <!-- Top Bar (unchanged) -->
        <nav class="bg-white shadow-sm sticky top-0 z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-gray-800">Babao Parking</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <!-- ========== VEHICLES SECTION ========== -->
            <div class="mb-12">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-semibold text-gray-800">My Vehicles</h2>
                    <button onclick="openVehicleModal()"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                        <i class="fas fa-plus"></i> Add Vehicle
                    </button>
                </div>
                <!-- Vehicles Filters -->
                <div class="filter-section flex flex-wrap gap-3 items-end">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Status</label>
                        <select id="vehicle-status-filter" class="border rounded-lg px-3 py-2 text-sm">
                            <option value="">All</option>
                            <option value="active">Active</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="retired">Retired</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Plate Number</label>
                        <input type="text" id="vehicle-search-filter" placeholder="Search..."
                            class="border rounded-lg px-3 py-2 text-sm w-48">
                    </div>
                    <div>
                        <button onclick="refreshVehicles()" class="refresh-btn"><i class="fas fa-sync-alt mr-1"></i>
                            Refresh</button>
                    </div>
                </div>
                <div id="vehicles-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-4"></div>
            </div>

            <!-- ========== ACTIVE TICKETS SECTION ========== -->
            <div class="mb-12">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-semibold text-gray-800">Active Tickets</h2>
                    <button onclick="openNewSessionModal()"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                        <i class="fas fa-parking"></i> New Session
                    </button>
                </div>
                <!-- Active Tickets Filters -->
                <div class="filter-section flex flex-wrap gap-3 items-end">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Vehicle (Plate)</label>
                        <input type="text" id="ticket-vehicle-filter" placeholder="Search plate..."
                            class="border rounded-lg px-3 py-2 text-sm w-40">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Slot Type</label>
                        <select id="ticket-slot-type-filter" class="border rounded-lg px-3 py-2 text-sm">
                            <option value="">All</option>
                            <option value="compact">Compact</option>
                            <option value="standard">Standard</option>
                            <option value="handicapped">Handicapped</option>
                            <option value="ev">EV</option>
                            <option value="motorcycle">Motorcycle</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Entry From</label>
                        <input type="date" id="ticket-date-from" class="border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Entry To</label>
                        <input type="date" id="ticket-date-to" class="border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <button onclick="refreshActiveTickets()" class="refresh-btn"><i
                                class="fas fa-sync-alt mr-1"></i> Refresh</button>
                    </div>
                </div>
                <div id="activeTicketsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
                </div>
            </div>

            <!-- ========== PAYMENT HISTORY SECTION ========== -->
            <div>
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Payment History</h2>
                <div class="filter-section flex flex-wrap gap-3 items-end">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Vehicle</label>
                        <input type="text" id="payment-vehicle-filter" placeholder="Search plate..."
                            class="border rounded-lg px-3 py-2 text-sm w-40">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Status</label>
                        <select id="payment-status-filter" class="border rounded-lg px-3 py-2 text-sm">
                            <option value="">All</option>
                            <option value="completed">Completed</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Payment Method</label>
                        <select id="payment-method-filter" class="border rounded-lg px-3 py-2 text-sm">
                            <option value="">All</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="gcash">GCash</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Date From</label>
                        <input type="date" id="payment-date-from" class="border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Date To</label>
                        <input type="date" id="payment-date-to" class="border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <button onclick="refreshPaymentTable()" class="refresh-btn"><i
                                class="fas fa-sync-alt mr-1"></i> Refresh</button>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow overflow-hidden mt-4">
                    <table id="payments-table" class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th>ID</th>
                                <th>Vehicle</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- ========== VEHICLE MODAL ========== -->
    <x-bladewind::modal name="vehicle-modal" title="Vehicle Form" :show_action_buttons="false">
        <form id="vehicle-form">
            <input type="hidden" id="vehicle_id">
            <div class="mb-4"><x-bladewind::input name="plate_number" label="Plate Number" required="true" />
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle Type</label>
                <select id="vehicle_type" name="vehicle_type"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="car">Car</option>
                    <option value="motorcycle">Motorcycle</option>
                    <option value="truck">Truck</option>
                    <option value="suv">SUV</option>
                    <option value="van">Van</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="status" name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="retired">Retired</option>
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <x-bladewind::button color="gray" onclick="hideModal('vehicle-modal')">Cancel</x-bladewind::button>
                <x-bladewind::button color="blue" onclick="submitVehicleForm()">Save</x-bladewind::button>
            </div>
        </form>
    </x-bladewind::modal>

    <!-- Delete Confirmation Modal -->
    <x-bladewind::modal name="delete-modal" title="Confirm Delete" :show_action_buttons="false">
        <div class="text-center">
            <p class="mb-4">Delete this vehicle? (Soft delete)</p>
            <div class="flex justify-center gap-2">
                <x-bladewind::button color="gray" onclick="hideModal('delete-modal')">Cancel</x-bladewind::button>
                <x-bladewind::button color="red" onclick="confirmVehicleDelete()">Deactivate</x-bladewind::button>
            </div>
        </div>
    </x-bladewind::modal>

    <!-- New Parking Session Modal -->
    <x-bladewind::modal name="sessionModal" title="Start Parking Session" :show_action_buttons="false">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Vehicle</label>
                <select id="session_vehicle_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">-- Choose vehicle --</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Available Slot</label>
                <select id="session_slot_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">-- First select vehicle --</option>
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <x-bladewind::button color="gray" onclick="hideModal('sessionModal')">Cancel</x-bladewind::button>
                <x-bladewind::button color="green" onclick="createTicket()">Start Parking</x-bladewind::button>
            </div>
        </div>
    </x-bladewind::modal>

    <!-- Payment Modal -->
    <x-bladewind::modal name="paymentModal" title="Complete Payment & Exit" :show_action_buttons="false">
        <input type="hidden" id="pay_ticket_id">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
            <select id="payment_method" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="gcash">GCash</option>
                <option value="other">Other</option>
            </select>
        </div>
        <div class="flex justify-end gap-2">
            <x-bladewind::button color="gray" onclick="hideModal('paymentModal')">Cancel</x-bladewind::button>
            <x-bladewind::button color="blue" onclick="submitPayment()">Pay & Exit</x-bladewind::button>
        </div>
    </x-bladewind::modal>

    <!-- Success & Error Modals -->
    <x-bladewind::modal name="success-modal" title="Success" :show_action_buttons="false">
        <div class="text-center">
            <div class="text-green-600 text-lg mb-2">✓ Operation successful!</div>
            <x-bladewind::button color="green" onclick="hideModal('success-modal')">OK</x-bladewind::button>
        </div>
    </x-bladewind::modal>
    <x-bladewind::modal name="error-modal" title="Error" :show_action_buttons="false">
        <div class="text-center">
            <div id="errorMsg" class="text-red-600 mb-2"></div>
            <x-bladewind::button color="red" onclick="hideModal('error-modal')">Close</x-bladewind::button>
        </div>
    </x-bladewind::modal>

    <script>
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const baseUrl = window.location.origin;

        // ========== Helper functions ==========
        window.showModal = (name) => document.querySelector(`[data-name="${name}"]`).showModal();
        window.hideModal = (name) => document.querySelector(`[data-name="${name}"]`).close();
        window.showError = (msg) => {
            document.getElementById('errorMsg').innerText = msg;
            showModal('error-modal');
        };

        function getVehicleFilters() {
            return {
                status: document.getElementById('vehicle-status-filter').value,
                search: document.getElementById('vehicle-search-filter').value,
            };
        }

        function getTicketFilters() {
            return {
                vehicle_search: document.getElementById('ticket-vehicle-filter').value,
                slot_type: document.getElementById('ticket-slot-type-filter').value,
                date_from: document.getElementById('ticket-date-from').value,
                date_to: document.getElementById('ticket-date-to').value,
            };
        }

        function getPaymentFilters() {
            return {
                vehicle_search: document.getElementById('payment-vehicle-filter').value,
                status: document.getElementById('payment-status-filter').value,
                payment_method: document.getElementById('payment-method-filter').value,
                date_from: document.getElementById('payment-date-from').value,
                date_to: document.getElementById('payment-date-to').value,
            };
        }

        // ========== VEHICLES ==========
        let currentVehicleId = null;
        async function loadVehicles() {
            const params = new URLSearchParams(getVehicleFilters());
            const res = await fetch(`${baseUrl}/user/vehicles?${params}`);
            const vehicles = await res.json();
            const container = document.getElementById('vehicles-container');
            if (!vehicles.length) {
                container.innerHTML =
                    '<div class="col-span-full text-center text-gray-500 py-8">No vehicles found.</div>';
                return;
            }
            container.innerHTML = vehicles.map(v => `
                <div class="bg-white rounded-xl shadow-sm border p-4 flex justify-between items-start">
                    <div>
                        <p class="font-mono font-bold text-lg">${escapeHtml(v.plate_number)}</p>
                        <p class="text-sm text-gray-500 capitalize mt-1">${v.vehicle_type}</p>
                        <span class="inline-block mt-2 px-2 py-1 rounded-full text-xs ${getStatusBadgeClass(v.status)}">${v.status}</span>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="editVehicle(${v.id})" class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></button>
                        <button onclick="deleteVehicle(${v.id})" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            `).join('');
            // update session vehicle dropdown
            const vehicleSelect = document.getElementById('session_vehicle_id');
            if (vehicleSelect) {
                vehicleSelect.innerHTML = '<option value="">-- Choose vehicle --</option>' + vehicles.filter(v => v
                    .status === 'active').map(v =>
                    `<option value="${v.id}">${v.plate_number} (${v.vehicle_type})</option>`).join('');
                vehicleSelect.onchange = () => loadAvailableSlots(vehicleSelect.value);
            }
        }
        window.refreshVehicles = () => loadVehicles();

        window.openVehicleModal = () => {
            currentVehicleId = null;
            document.getElementById('vehicle-form').reset();
            document.getElementById('vehicle_id').value = '';
            showModal('vehicle-modal');
        };
        window.editVehicle = async (id) => {
            const res = await fetch(`${baseUrl}/user/vehicles/${id}`);
            const v = await res.json();
            if (!res.ok) return showError(v.message);
            currentVehicleId = id;
            document.getElementById('vehicle_id').value = id;
            document.querySelector('input[name="plate_number"]').value = v.plate_number;
            document.getElementById('vehicle_type').value = v.vehicle_type;
            document.getElementById('status').value = v.status;
            showModal('vehicle-modal');
        };
        window.submitVehicleForm = async () => {
            const id = document.getElementById('vehicle_id').value;
            const url = id ? `${baseUrl}/user/vehicles/${id}` : `${baseUrl}/user/vehicles`;
            const method = id ? 'PUT' : 'POST';
            const payload = {
                plate_number: document.querySelector('input[name="plate_number"]').value,
                vehicle_type: document.getElementById('vehicle_type').value,
                status: document.getElementById('status').value,
            };
            const res = await fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok) return showError(data.message);
            hideModal('vehicle-modal');
            loadVehicles();
            showModal('success-modal');
        };
        let vehicleToDelete = null;
        window.deleteVehicle = (id) => {
            vehicleToDelete = id;
            showModal('delete-modal');
        };
        window.confirmVehicleDelete = async () => {
            if (!vehicleToDelete) return;
            const res = await fetch(`${baseUrl}/user/vehicles/${vehicleToDelete}`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrf
                }
            });
            const data = await res.json();
            if (!res.ok) showError(data.message);
            else {
                loadVehicles();
                hideModal('delete-modal');
                showModal('success-modal');
            }
            vehicleToDelete = null;
        };

        // ========== SLOTS (for new session) ==========
        async function loadAvailableSlots(vehicleId) {
            if (!vehicleId) {
                document.getElementById('session_slot_id').innerHTML =
                    '<option value="">-- First select vehicle --</option>';
                return;
            }
            const vRes = await fetch(`${baseUrl}/user/vehicles/${vehicleId}`);
            const vehicle = await vRes.json();
            if (!vRes.ok) return;
            const slotRes = await fetch(`${baseUrl}/user/slots/available?vehicle_type=${vehicle.vehicle_type}`);
            const slots = await slotRes.json();
            const select = document.getElementById('session_slot_id');
            if (!slots.length) {
                select.innerHTML = '<option value="">No available slots</option>';
                return;
            }
            select.innerHTML = slots.map(s => `<option value="${s.id}">${s.slot_number} (${s.type})</option>`).join('');
        }
        window.openNewSessionModal = () => {
            document.getElementById('session_vehicle_id').value = '';
            document.getElementById('session_slot_id').innerHTML =
                '<option value="">-- First select vehicle --</option>';
            showModal('sessionModal');
        };
        window.createTicket = async () => {
            const vehicle_id = document.getElementById('session_vehicle_id').value;
            const slot_id = document.getElementById('session_slot_id').value;
            if (!vehicle_id || !slot_id) return showError('Please select vehicle and slot');
            const res = await fetch(`${baseUrl}/user/tickets`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    vehicle_id,
                    slot_id
                })
            });
            const data = await res.json();
            if (!res.ok) return showError(data.message);
            hideModal('sessionModal');
            loadActiveTickets();
            showModal('success-modal');
        };

        // ========== ACTIVE TICKETS ==========
        async function loadActiveTickets() {
            const params = new URLSearchParams(getTicketFilters());
            const res = await fetch(`${baseUrl}/user/tickets/active?${params}`);
            const tickets = await res.json();
            const container = document.getElementById('activeTicketsContainer');
            if (!tickets.length) {
                container.innerHTML =
                    '<div class="col-span-full text-center text-gray-500 py-8">No active tickets.</div>';
                return;
            }
            container.innerHTML = tickets.map(t => `
                <div class="bg-white rounded-xl shadow-sm border p-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold">${t.plate_number} | Slot ${t.slot_number}</p>
                            <p class="text-sm text-gray-500">Entry: ${new Date(t.entry_time).toLocaleString()}</p>
                            <p class="text-xs text-gray-400">Type: ${t.slot_type}</p>
                        </div>
                        <button onclick="openPaymentModal(${t.id})" class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm hover:bg-blue-200">Exit & Pay</button>
                    </div>
                </div>
            `).join('');
        }
        window.refreshActiveTickets = () => loadActiveTickets();

        let currentTicketId = null;
        window.openPaymentModal = (ticketId) => {
            currentTicketId = ticketId;
            document.getElementById('pay_ticket_id').value = ticketId;
            document.getElementById('payment_method').value = 'cash';
            showModal('paymentModal');
        };
        window.submitPayment = async () => {
            const method = document.getElementById('payment_method').value;
            const res = await fetch(`${baseUrl}/user/tickets/${currentTicketId}/complete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    payment_method: method
                })
            });
            const data = await res.json();
            if (!res.ok) return showError(data.message);
            hideModal('paymentModal');
            loadActiveTickets();
            refreshPaymentTable();
            showModal('successModal');
        };

        // ========== PAYMENTS ==========
        let paymentsTable;

        function initPaymentsTable() {
            paymentsTable = new DataTable('#payments-table', {
                ajax: {
                    url: `${baseUrl}/user/payments`,
                    data: (d) => ({
                        ...d,
                        ...getPaymentFilters()
                    })
                },
                processing: true,
                serverSide: true,
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'plate_number'
                    },
                    {
                        data: 'amount',
                        render: d => `₱${parseFloat(d).toFixed(2)}`
                    },
                    {
                        data: 'payment_method',
                        render: d => d.charAt(0).toUpperCase() + d.slice(1)
                    },
                    {
                        data: 'payment_time',
                        render: d => d ? new Date(d).toLocaleString() : '—'
                    },
                    {
                        data: 'status',
                        render: d =>
                            `<span class="px-2 py-1 rounded-full text-xs font-medium ${getPaymentStatusClass(d)}">${d}</span>`
                    }
                ]
            });
        }

        function refreshPaymentTable() {
            if (paymentsTable) paymentsTable.ajax.reload();
        }
        window.refreshPaymentTable = refreshPaymentTable;

        function getStatusBadgeClass(s) {
            switch (s) {
                case 'active':
                    return 'bg-emerald-100 text-emerald-700';
                case 'inactive':
                    return 'bg-red-100 text-red-700';
                case 'maintenance':
                    return 'bg-amber-100 text-amber-700';
                default:
                    return 'bg-gray-100 text-gray-700';
            }
        }

        function getPaymentStatusClass(s) {
            switch (s) {
                case 'completed':
                    return 'bg-emerald-100 text-emerald-700';
                case 'pending':
                    return 'bg-yellow-100 text-yellow-700';
                default:
                    return 'bg-red-100 text-red-700';
            }
        }

        function escapeHtml(str) {
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // Initial load
        loadVehicles();
        loadActiveTickets();
        initPaymentsTable();
    </script>
</body>

</html>
