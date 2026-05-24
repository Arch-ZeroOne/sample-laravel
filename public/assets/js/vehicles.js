console.log("Vehicle JS loaded");

// Safe base URL fallback
const baseUrl =
    window.BASE_URL && window.BASE_URL.baseUrl ? window.BASE_URL.baseUrl : "";

// ─── SVG Icons for vehicle types ───────────────────────────────────
const vehicleIcons = {
    car: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M3 13.5L4.5 8.5A2 2 0 016.4 7h11.2a2 2 0 011.9 1.5L21 13.5V19a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H6v1a1 1 0 01-1 1H4a1 1 0 01-1-1v-5.5z"/><circle cx="7.5" cy="14.5" r="1.5"/><circle cx="16.5" cy="14.5" r="1.5"/><path d="M3 13.5h18M6.4 7l1.1-3h9l1.1 3" stroke="currentColor" stroke-width="0.5" fill="none"/></svg>`,
    motorcycle: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><circle cx="5" cy="15" r="3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="19" cy="15" r="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M5 15h3l3-6h3l3 3h2M12 9l1 3" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/><path d="M15 6h3l1 3" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/></svg>`,
    truck: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M1 3h14v11H1zM15 8h4l3 3v4h-7V8z"/><circle cx="5.5" cy="17.5" r="1.5"/><circle cx="18.5" cy="17.5" r="1.5"/></svg>`,
    suv: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M2 14l2-6h16l2 6v4a1 1 0 01-1 1h-1.5a1 1 0 01-1-1v-1H5.5v1a1 1 0 01-1 1H3a1 1 0 01-1-1v-4z"/><path d="M4 8l2-4h12l2 4" fill="none" stroke="currentColor" stroke-width="0.5"/><rect x="4" y="5" width="7" height="3" rx="0.5"/><rect x="13" y="5" width="7" height="3" rx="0.5"/><circle cx="7" cy="15" r="1.5"/><circle cx="17" cy="15" r="1.5"/></svg>`,
    van: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M1 7h14v10H1zM15 10h5l3 3v4h-8V10z"/><rect x="3" y="9" width="4" height="4" rx="0.5"/><rect x="9" y="9" width="4" height="4" rx="0.5"/><circle cx="5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/></svg>`,
};

const vehicleTypeConfig = {
    car: {
        label: "Car",
        bg: "bg-blue-50",
        text: "text-blue-700",
        border: "border-blue-200",
    },
    motorcycle: {
        label: "Motorcycle",
        bg: "bg-orange-50",
        text: "text-orange-700",
        border: "border-orange-200",
    },
    truck: {
        label: "Truck",
        bg: "bg-slate-50",
        text: "text-slate-700",
        border: "border-slate-200",
    },
    suv: {
        label: "SUV",
        bg: "bg-green-50",
        text: "text-green-700",
        border: "border-green-200",
    },
    van: {
        label: "Van",
        bg: "bg-purple-50",
        text: "text-purple-700",
        border: "border-purple-200",
    },
};

const statusConfig = {
    active: {
        label: "Active",
        bg: "bg-emerald-50",
        text: "text-emerald-700",
        border: "border-emerald-200",
        dot: "bg-emerald-500",
    },
    inactive: {
        label: "Inactive",
        bg: "bg-red-50",
        text: "text-red-600",
        border: "border-red-200",
        dot: "bg-red-400",
    },
    maintenance: {
        label: "Maintenance",
        bg: "bg-amber-50",
        text: "text-amber-700",
        border: "border-amber-200",
        dot: "bg-amber-400",
    },
    retired: {
        label: "Retired",
        bg: "bg-gray-100",
        text: "text-gray-500",
        border: "border-gray-200",
        dot: "bg-gray-400",
    },
};

// DataTable initialization with filters
const vehicle_table = new DataTable("#vehicle_table", {
    ajax: {
        url: `${window.location.origin}/vehicles/list`,
        data: function (d) {
            // Add filter parameters to every request
            d.status = document.getElementById("filter-status")?.value || "";
            d.plate = document.getElementById("filter-plate")?.value || "";
            d.type = document.getElementById("filter-type")?.value || "";
        },
    },
    processing: true,
    serverSide: true,
    stateSave: true,
    columns: [
        { data: "id", name: "id", title: "ID", width: "60px" },
        {
            data: "plate_number",
            name: "plate_number",
            title: "Plate Number",
            render: (data) =>
                `<span class="font-mono font-semibold tracking-widest text-gray-800">${data}</span>`,
        },
        {
            data: "vehicle_type",
            name: "vehicle_type",
            title: "Vehicle Type",
            render: (data) => {
                const cfg = vehicleTypeConfig[data];
                const icon = vehicleIcons[data];
                if (!cfg)
                    return `<span class="text-gray-400 italic text-sm">${data ?? "Unknown"}</span>`;
                return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border text-xs font-semibold ${cfg.bg} ${cfg.text} ${cfg.border}">${icon ?? ""} ${cfg.label}</span>`;
            },
        },
        {
            data: "status",
            name: "status",
            title: "Status",
            render: (data) => {
                const key = (data ?? "").toLowerCase();
                const cfg = statusConfig[key] ?? {
                    label: data ?? "Unknown",
                    bg: "bg-gray-100",
                    text: "text-gray-500",
                    border: "border-gray-200",
                    dot: "bg-gray-400",
                };
                return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium ${cfg.bg} ${cfg.text} ${cfg.border}"><span class="w-1.5 h-1.5 rounded-full ${cfg.dot} shrink-0"></span>${cfg.label}</span>`;
            },
        },
        {
            data: "created_at",
            name: "created_at",
            title: "Registered On",
            render: (data) =>
                data
                    ? new Date(data).toLocaleDateString("en-PH", {
                          year: "numeric",
                          month: "short",
                          day: "numeric",
                      })
                    : "—",
        },
        {
            data: "updated_at",
            name: "updated_at",
            title: "Last Update",
            render: (data) =>
                data
                    ? new Date(data).toLocaleDateString("en-PH", {
                          year: "numeric",
                          month: "short",
                          day: "numeric",
                          hour: "2-digit",
                          minute: "2-digit",
                      })
                    : "—",
        },
        {
            data: null,
            title: "Actions",
            orderable: false,
            searchable: false,
            render: (row) => {
                const id = row.id;
                const status = (row.status || "").toLowerCase();
                const isInactive = status === "inactive";
                return `
                    <div class="flex items-center gap-2">
                        <button onclick="editVehicle(${id})" class="text-blue-600 hover:text-blue-800 transition" title="Edit Vehicle">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        ${
                            isInactive
                                ? `
                            <button onclick="restoreVehicle(${id})" class="text-green-600 hover:text-green-800 transition" title="Restore Vehicle">
                                <i class="fa-solid fa-undo-alt"></i>
                            </button>
                        `
                                : `
                            <button onclick="deleteVehicle(${id})" class="text-red-600 hover:text-red-800 transition" title="Deactivate Vehicle">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        `
                        }
                    </div>
                `;
            },
        },
    ],
});

// ========== Global modal helpers ==========
window.showModal = function (modalName) {
    const modal = document.querySelector(`[data-name="${modalName}"]`);
    if (modal) modal.showModal();
};

window.hideModal = function (modalName) {
    const modal = document.querySelector(`[data-name="${modalName}"]`);
    if (modal) modal.close();
};

window.showError = function (msg) {
    const errorEl = document.getElementById("error-message");
    if (errorEl) errorEl.innerText = msg;
    showModal("error-modal");
};

// ========== Create / Edit logic ==========
let currentVehicleId = null;

window.openCreateModal = function () {
    currentVehicleId = null;
    const form = document.getElementById("vehicle-form");
    const idInput = document.getElementById("vehicle_id");
    if (form) form.reset();
    if (idInput) idInput.value = "";
    showModal("vehicle-modal");
};

window.editVehicle = async function (id) {
    try {
        const res = await fetch(`${baseUrl}/vehicles/${id}`);
        if (!res.ok) throw new Error("Failed to fetch vehicle");
        const vehicle = await res.json();
        currentVehicleId = id;
        document.getElementById("vehicle_id").value = id;
        document.querySelector('input[name="plate_number"]').value =
            vehicle.plate_number;
        document.querySelector('select[name="vehicle_type"]').value =
            vehicle.vehicle_type;
        document.querySelector('select[name="status"]').value =
            vehicle.status ?? "active";
        showModal("vehicle-modal");
    } catch (err) {
        console.log(err);
        showError(err.message);
    }
};

window.submitVehicleForm = async function () {
    const id = document.getElementById("vehicle_id").value;
    const url = id ? `${baseUrl}/vehicles/${id}` : `${baseUrl}/vehicles`;
    const method = id ? "PUT" : "POST";

    const formData = {
        plate_number: document.querySelector('input[name="plate_number"]')
            .value,
        vehicle_type: document.querySelector('select[name="vehicle_type"]')
            .value,
        status: document.querySelector('select[name="status"]').value,
    };

    try {
        const res = await fetch(url, {
            method,
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
            body: JSON.stringify(formData),
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Operation failed");
        hideModal("vehicle-modal");
        vehicle_table.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};

// ========== Delete (deactivate) ==========
let vehicleToDelete = null;

window.deleteVehicle = function (id) {
    vehicleToDelete = id;
    showModal("delete-modal");
};

window.confirmDelete = async function () {
    if (!vehicleToDelete) return;
    try {
        const res = await fetch(`${baseUrl}/vehicles/${vehicleToDelete}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
                Accept: "application/json",
            },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Deactivation failed");
        hideModal("delete-modal");
        vehicle_table.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        hideModal("delete-modal");
        showError(err.message);
    }
    vehicleToDelete = null;
};

// ========== Restore function ==========
window.restoreVehicle = async function (id) {
    if (!confirm("Restore this vehicle? It will become active again.")) return;
    try {
        const res = await fetch(`${baseUrl}/vehicles/${id}/restore`, {
            method: "PATCH",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
                Accept: "application/json",
            },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Restore failed");
        vehicle_table.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};

// ========== Bind filter inputs (optional auto‑refresh) ==========
if (document.getElementById("apply-filters")) {
    document
        .getElementById("apply-filters")
        .addEventListener("click", () => vehicle_table.ajax.reload());
} else {
    // If you don't have an "Apply Filters" button, reload on input change
    const statusFilter = document.getElementById("filter-status");
    const plateFilter = document.getElementById("filter-plate");
    const typeFilter = document.getElementById("filter-type");
    if (statusFilter)
        statusFilter.addEventListener("change", () =>
            vehicle_table.ajax.reload(),
        );
    if (plateFilter)
        plateFilter.addEventListener(
            "input",
            debounce(() => vehicle_table.ajax.reload(), 500),
        );
    if (typeFilter)
        typeFilter.addEventListener("change", () =>
            vehicle_table.ajax.reload(),
        );
}

function debounce(func, delay) {
    let timeout;
    return function () {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, arguments), delay);
    };
}
