console.log("Parking Slot JS loaded");

// ─── SVG Icons for slot types ─────────────────────────────────────
const slotIcons = {
    compact: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/><rect x="3" y="3" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>`,
    standard: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><rect x="4" y="4" width="16" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="12" r="2" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>`,
    handicapped: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><circle cx="12" cy="8" r="2" fill="currentColor"/><path d="M12 12v4M9 14h6" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="12" cy="18" r="2" fill="none" stroke="currentColor" stroke-width="2"/><rect x="3" y="3" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>`,
    ev: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M5 3h14v18H5z" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M9 7l3-3 3 3M12 4v10" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="12" cy="20" r="1.5" fill="none" stroke="currentColor"/><path d="M10 13l2-2 2 2" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>`,
    motorcycle: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><circle cx="5" cy="15" r="3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="19" cy="15" r="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M5 15h3l3-6h3l3 3h2M12 9l1 3" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/><path d="M15 6h3l1 3" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/></svg>`,
};

const slotTypeConfig = {
    compact: {
        label: "Compact",
        bg: "bg-blue-50",
        text: "text-blue-700",
        border: "border-blue-200",
    },
    standard: {
        label: "Standard",
        bg: "bg-gray-50",
        text: "text-gray-700",
        border: "border-gray-200",
    },
    handicapped: {
        label: "Handicapped",
        bg: "bg-indigo-50",
        text: "text-indigo-700",
        border: "border-indigo-200",
    },
    ev: {
        label: "EV Charging",
        bg: "bg-green-50",
        text: "text-green-700",
        border: "border-green-200",
    },
    motorcycle: {
        label: "Motorcycle",
        bg: "bg-orange-50",
        text: "text-orange-700",
        border: "border-orange-200",
    },
};

const slotStatusConfig = {
    available: {
        label: "Available",
        bg: "bg-emerald-50",
        text: "text-emerald-700",
        border: "border-emerald-200",
        dot: "bg-emerald-500",
    },
    occupied: {
        label: "Occupied",
        bg: "bg-red-50",
        text: "text-red-600",
        border: "border-red-200",
        dot: "bg-red-500",
    },
    reserved: {
        label: "Reserved",
        bg: "bg-amber-50",
        text: "text-amber-700",
        border: "border-amber-200",
        dot: "bg-amber-500",
    },
    maintenance: {
        label: "Maintenance",
        bg: "bg-slate-100",
        text: "text-slate-600",
        border: "border-slate-200",
        dot: "bg-slate-400",
    },
};

// DataTable initialization
const parkingSlotsTable = new DataTable("#parking_slots_table", {
    ajax: {
        url: `${window.location.origin}/parking-slots/list`,
        data: function (d) {
            d.status = document.getElementById("filter-status")?.value || "";
            d.slot = document.getElementById("filter-slot")?.value || "";
            d.type = document.getElementById("filter-type")?.value || "";
        },
    },
    processing: true,
    serverSide: true,
    stateSave: true,
    columns: [
        { data: "id", name: "id", title: "ID", width: "60px" },
        {
            data: "slot_number",
            name: "slot_number",
            title: "Slot Number",
            render: (data) =>
                `<span class="font-mono font-semibold tracking-wider text-gray-800">${data}</span>`,
        },
        {
            data: "type",
            name: "type",
            title: "Slot Type",
            render: (data) => {
                const cfg = slotTypeConfig[data];
                const icon = slotIcons[data];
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
                const cfg = slotStatusConfig[key] ?? {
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
            title: "Created On",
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
                const status = row.status?.toLowerCase();
                const isMaintenance = status === "maintenance";
                const slotNumber = row.slot_number;
                const slotType = row.type;

                return `
                    <div class="flex items-center gap-2">
                        <button onclick="editSlot(${id})" class="text-blue-600 hover:text-blue-800 transition" title="Edit Slot">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        ${
                            isMaintenance
                                ? `
                            <button onclick="restoreSlot(${id}, '${slotNumber}', '${slotType}')" class="text-green-600 hover:text-green-800 transition" title="Restore Slot">
                                <i class="fa-solid fa-undo-alt"></i>
                            </button>
                        `
                                : `
                            <button onclick="deactivateSlot(${id})" class="text-red-600 hover:text-red-800 transition" title="Deactivate Slot">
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
// Add event listener for Apply Filters button
const applyBtn = document.getElementById("apply-filters");
if (applyBtn) {
    applyBtn.addEventListener("click", () => parkingSlotsTable.ajax.reload());
}
// ========== Create / Edit logic ==========
let currentSlotId = null;

window.openCreateModal = function () {
    currentSlotId = null;
    const form = document.getElementById("slot-form");
    const idInput = document.getElementById("slot_id");
    if (form) form.reset();
    if (idInput) idInput.value = "";
    const statusSelect = document.querySelector('select[name="status"]');
    if (statusSelect) statusSelect.value = "available";
    showModal("slot-modal");
};

window.editSlot = async function (id) {
    try {
        const res = await fetch(`${baseUrl}/parking-slots/${id}`);
        if (!res.ok) throw new Error("Failed to fetch parking slot");
        const slot = await res.json();
        currentSlotId = id;
        document.getElementById("slot_id").value = id;
        document.querySelector('input[name="slot_number"]').value =
            slot.slot_number;
        document.querySelector('select[name="type"]').value = slot.type;
        document.querySelector('select[name="status"]').value =
            slot.status ?? "available";
        showModal("slot-modal");
    } catch (err) {
        console.log(err);
        showError(err.message);
    }
};

window.submitSlotForm = async function () {
    const id = document.getElementById("slot_id").value;
    const url = id
        ? `${baseUrl}/parking-slots/${id}`
        : `${baseUrl}/parking-slots`;
    const method = id ? "PUT" : "POST";

    const formData = {
        slot_number: document.querySelector('input[name="slot_number"]').value,
        type: document.querySelector('select[name="type"]').value,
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
        hideModal("slot-modal");
        parkingSlotsTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};

// ========== Deactivate (PUT to /delete/{id}) ==========
window.deactivateSlot = function (id) {
    if (
        confirm(
            "Deactivate this parking slot? It will be set to Maintenance mode.",
        )
    ) {
        deactivateSlotRequest(id);
    }
};

async function deactivateSlotRequest(id) {
    try {
        const res = await fetch(`${baseUrl}/parking-slots/delete/${id}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Deactivation failed");
        parkingSlotsTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
}

// ========== Restore (PUT to /{id}) ==========
window.restoreSlot = async function (id, slotNumber, slotType) {
    if (!confirm("Restore this parking slot? It will become Available again."))
        return;

    try {
        const updateRes = await fetch(
            `${baseUrl}/parking-slots/restore/${id}`,
            {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                },
                body: JSON.stringify({
                    slot_number: slotNumber,
                    type: slotType,
                    status: "available",
                }),
            },
        );
        const data = await updateRes.json();
        if (!updateRes.ok) throw new Error(data.message || "Restore failed");
        parkingSlotsTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};
function debounce(func, delay) {
    let timeout;
    return function () {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, arguments), delay);
    };
}
