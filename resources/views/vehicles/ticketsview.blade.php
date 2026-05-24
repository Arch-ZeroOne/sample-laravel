<x-app-layout>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-800">Manage Tickets</h2>
            <x-bladewind::button color="green" icon="plus" onclick="openCreateTicketModal()">Add
                Ticket</x-bladewind::button>
        </div>
        {{-- Filters --}}
        <div class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="filter-status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">All</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle (Plate)</label>
                <input type="text" id="filter-vehicle" placeholder="Search plate..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Slot Number</label>
                <input type="text" id="filter-slot" placeholder="Search slot..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Entry From</label>
                <input type="date" id="filter-date-from" class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Entry To</label>
                <input type="date" id="filter-date-to" class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div class="flex items-end">
                <button id="apply-filters"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Apply Filters</button>
            </div>
        </div>
        <table id="tickets_table" class="display text-slate-800 w-full">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Vehicle (Plate)</th>
                    <th>Slot</th>
                    <th>Entry Time</th>
                    <th>Exit Time</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </div>

    {{-- Create / Edit Modal --}}
    <x-bladewind::modal name="ticket-modal" title="Ticket Form" :show_action_buttons="false">
        <form id="ticket-form">
            @csrf
            <input type="hidden" id="ticket_id" name="ticket_id">

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle <span
                        class="text-red-500">*</span></label>
                <select name="vehicle_id" id="vehicle_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800">
                    <option value="">Select Vehicle</option>
                    @foreach ($vehicles = DB::table('vehicles')->where('status', 'active')->get() as $vehicle)
                        <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} ({{ $vehicle->vehicle_type }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Parking Slot <span
                        class="text-red-500">*</span></label>
                <select name="slot_id" id="slot_id" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800">
                    <option value="">Select Slot</option>
                    @foreach ($slots = DB::table('parking_slots')->where('status', 'available')->get() as $slot)
                        <option value="{{ $slot->id }}">{{ $slot->slot_number }} ({{ $slot->type }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <x-bladewind::input name="entry_time" label="Entry Time" type="datetime-local" required="true" />
            </div>

            <div class="mb-4">
                <x-bladewind::input name="exit_time" label="Exit Time" type="datetime-local" />
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Status <span
                        class="text-red-500">*</span></label>
                <select name="status" id="ticket_status" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-800">
                    <option value="active">🟢 Active</option>
                    <option value="completed">✅ Completed</option>
                    <option value="cancelled">🔴 Cancelled</option>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <x-bladewind::button color="gray" onclick="hideModal('ticket-modal')">Cancel</x-bladewind::button>
                <x-bladewind::button color="blue" onclick="submitTicketForm()">Save Ticket</x-bladewind::button>
            </div>
        </form>
    </x-bladewind::modal>

    {{-- Success Modal --}}
    <x-bladewind::modal name="success-modal" title="Success" :show_action_buttons="false">
        <div class="text-center">
            <svg class="w-12 h-12 mx-auto mb-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <div class="text-green-600 text-lg mb-2">✓ Ticket saved successfully!</div>
            <x-bladewind::button color="green" onclick="hideModal('success-modal')">OK</x-bladewind::button>
        </div>
    </x-bladewind::modal>

    {{-- Delete Confirmation Modal --}}
    <x-bladewind::modal name="delete-modal" title="Confirm Cancellation" :show_action_buttons="false">
        <div class="text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <p class="mb-4 text-gray-700">Cancel this ticket? It will be marked as <strong>Cancelled</strong>.</p>
            <div class="flex justify-center gap-2">
                <x-bladewind::button color="gray" onclick="hideModal('delete-modal')">No, Keep</x-bladewind::button>
                <x-bladewind::button color="red" onclick="confirmTicketDelete()">Yes, Cancel</x-bladewind::button>
            </div>
        </div>
    </x-bladewind::modal>

    {{-- Error Modal --}}
    <x-bladewind::modal name="error-modal" title="Error" :show_action_buttons="false">
        <div class="text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-red-500" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div id="error-message" class="text-red-600 text-lg mb-2"></div>
            <x-bladewind::button color="red" onclick="hideModal('error-modal')">Close</x-bladewind::button>
        </div>
    </x-bladewind::modal>
</x-app-layout>
