<x-app-layout>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-800">Manage Parking Slots</h2>
            <x-bladewind::button color="green" icon="plus" onclick="openCreateModal()">Add Slot</x-bladewind::button>
        </div>

        {{-- Filters --}}
        <div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select id="filter-status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">All</option>
                    <option value="available">Available</option>
                    <option value="occupied">Occupied</option>
                    <option value="reserved">Reserved</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Slot Number</label>
                <input type="text" id="filter-slot" placeholder="Search..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Slot Type</label>
                <select id="filter-type" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">All</option>
                    <option value="compact">Compact</option>
                    <option value="standard">Standard</option>
                    <option value="handicapped">Handicapped</option>
                    <option value="ev">EV Charging</option>
                    <option value="motorcycle">Motorcycle</option>
                </select>
            </div>
            <div class="flex items-end">
                <button id="apply-filters"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Apply Filters</button>
            </div>
        </div>

        <table id="parking_slots_table" class="display text-slate-800 w-full">
            <!-- ... existing table header ... -->
        </table>
    </div>

    <!-- Modals unchanged ... -->
</x-app-layout>
