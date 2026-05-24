console.log("Tickets JS loaded");

// Status badge config
const ticketStatusConfig = {
    active: {
        label: "Active",
        bg: "bg-emerald-50",
        text: "text-emerald-700",
        border: "border-emerald-200",
        dot: "bg-emerald-500",
    },
    completed: {
        label: "Completed",
        bg: "bg-blue-50",
        text: "text-blue-700",
        border: "border-blue-200",
        dot: "bg-blue-500",
    },
    cancelled: {
        label: "Cancelled",
        bg: "bg-red-50",
        text: "text-red-600",
        border: "border-red-200",
        dot: "bg-red-500",
    },
};

// DataTable initialization with filters
const ticketsTable = new DataTable("#tickets_table", {
    ajax: {
        url: `${window.location.origin}/tickets/list`,
        data: function (d) {
            d.status = document.getElementById("filter-status")?.value || "";
            d.vehicle = document.getElementById("filter-vehicle")?.value || "";
            d.slot = document.getElementById("filter-slot")?.value || "";
            d.date_from =
                document.getElementById("filter-date-from")?.value || "";
            d.date_to = document.getElementById("filter-date-to")?.value || "";
        },
    },
    processing: true,
    serverSide: true,
    stateSave: true,
    columns: [
        { data: "id", name: "id", title: "ID", width: "60px" },
        { data: "plate_number", name: "plate_number", title: "Vehicle" },
        { data: "slot_number", name: "slot_number", title: "Slot" },
        {
            data: "entry_time",
            name: "entry_time",
            title: "Entry Time",
            render: (data) => (data ? new Date(data).toLocaleString() : "—"),
        },
        {
            data: "exit_time",
            name: "exit_time",
            title: "Exit Time",
            render: (data) => (data ? new Date(data).toLocaleString() : "—"),
        },
        {
            data: "status",
            name: "status",
            title: "Status",
            render: (data) => {
                const key = (data ?? "").toLowerCase();
                const cfg = ticketStatusConfig[key] ?? {
                    label: data,
                    bg: "bg-gray-100",
                    text: "text-gray-500",
                    border: "border-gray-200",
                    dot: "bg-gray-400",
                };
                return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium ${cfg.bg} ${cfg.text} ${cfg.border}"><span class="w-1.5 h-1.5 rounded-full ${cfg.dot}"></span>${cfg.label}</span>`;
            },
        },
        {
            data: "created_at",
            name: "created_at",
            title: "Created At",
            render: (data) => (data ? new Date(data).toLocaleString() : "—"),
        },
        {
            data: null,
            title: "Actions",
            orderable: false,
            searchable: false,
            render: (row) => {
                const id = row.id;
                const status = row.status?.toLowerCase();
                const isCancelled = status === "cancelled";
                return `
                    <div class="flex items-center gap-2">
                        <button onclick="editTicket(${id})" class="text-blue-600 hover:text-blue-800" title="Edit Ticket">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        ${
                            !isCancelled
                                ? `
                            <button onclick="cancelTicket(${id})" class="text-red-600 hover:text-red-800" title="Cancel Ticket">
                                <i class="fa-solid fa-ban"></i>
                            </button>
                        `
                                : `
                            <button onclick="restoreTicket(${id})" class="text-green-600 hover:text-green-800" title="Restore Ticket (Set to Active)">
                                <i class="fa-solid fa-undo-alt"></i>
                            </button>
                        `
                        }
                    </div>
                `;
            },
        },
    ],
});

// Apply filters button
const applyFiltersBtn = document.getElementById("apply-filters");
if (applyFiltersBtn) {
    applyFiltersBtn.addEventListener("click", () => ticketsTable.ajax.reload());
}

// ========== Create / Edit logic (unchanged) ==========
let currentTicketId = null;

window.openCreateTicketModal = function () {
    currentTicketId = null;
    const form = document.getElementById("ticket-form");
    const idInput = document.getElementById("ticket_id");
    if (form) form.reset();
    if (idInput) idInput.value = "";
    document.getElementById("ticket_status").value = "active";
    showModal("ticket-modal");
};

window.editTicket = async function (id) {
    try {
        const res = await fetch(`${baseUrl}/tickets/${id}`);
        if (!res.ok) throw new Error("Failed to fetch ticket");
        const ticket = await res.json();
        currentTicketId = id;
        document.getElementById("ticket_id").value = id;
        document.getElementById("vehicle_id").value = ticket.vehicle_id;
        document.getElementById("slot_id").value = ticket.slot_id;
        document.querySelector('input[name="entry_time"]').value =
            ticket.entry_time ? ticket.entry_time.slice(0, 16) : "";
        document.querySelector('input[name="exit_time"]').value =
            ticket.exit_time ? ticket.exit_time.slice(0, 16) : "";
        document.getElementById("ticket_status").value = ticket.status;
        showModal("ticket-modal");
    } catch (err) {
        console.log(err);
        showError(err.message);
    }
};

window.submitTicketForm = async function () {
    const id = document.getElementById("ticket_id").value;
    const url = id ? `${baseUrl}/tickets/${id}` : `${baseUrl}/tickets`;
    const method = id ? "PUT" : "POST";

    const formData = {
        vehicle_id: document.getElementById("vehicle_id").value,
        slot_id: document.getElementById("slot_id").value,
        entry_time: document.querySelector('input[name="entry_time"]').value,
        exit_time:
            document.querySelector('input[name="exit_time"]').value || null,
        status: document.getElementById("ticket_status").value,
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
        hideModal("ticket-modal");
        ticketsTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};

// ========== Cancel (soft delete) ==========
let ticketToCancel = null;

window.cancelTicket = function (id) {
    ticketToCancel = id;
    showModal("delete-modal");
};

window.confirmTicketDelete = async function () {
    if (!ticketToCancel) return;
    try {
        const res = await fetch(`${baseUrl}/tickets/delete/${ticketToCancel}`, {
            method: "PUT",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
                Accept: "application/json",
            },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Cancellation failed");
        hideModal("delete-modal");
        ticketsTable.ajax.reload();
    } catch (err) {
        hideModal("delete-modal");
        showError(err.message);
    }
    ticketToCancel = null;
};

// ========== Restore (set status back to active) ==========
window.restoreTicket = async function (id) {
    if (!confirm("Restore this ticket? It will become Active again.")) return;

    try {
        const getRes = await fetch(`${baseUrl}/tickets/${id}`);
        if (!getRes.ok) throw new Error("Failed to fetch ticket data");
        const ticket = await getRes.json();

        const updateRes = await fetch(`${baseUrl}/tickets/${id}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
            body: JSON.stringify({
                vehicle_id: ticket.vehicle_id,
                slot_id: ticket.slot_id,
                entry_time: ticket.entry_time,
                exit_time: ticket.exit_time,
                status: "active",
            }),
        });
        const data = await updateRes.json();
        if (!updateRes.ok) throw new Error(data.message || "Restore failed");
        ticketsTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};
