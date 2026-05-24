console.log("Payments JS loaded");

// Status badge config (unique to payments)
const paymentStatusConfig = {
    completed: {
        label: "Completed",
        bg: "bg-emerald-50",
        text: "text-emerald-700",
        border: "border-emerald-200",
        dot: "bg-emerald-500",
    },
    pending: {
        label: "Pending",
        bg: "bg-yellow-50",
        text: "text-yellow-700",
        border: "border-yellow-200",
        dot: "bg-yellow-500",
    },
    cancelled: {
        label: "Cancelled",
        bg: "bg-red-50",
        text: "text-red-600",
        border: "border-red-200",
        dot: "bg-red-500",
    },
};

// Payment method icons
const paymentMethodIcons = { cash: "💵", card: "💳", gcash: "📱", other: "🔄" };

// DataTable initialization with filters
const paymentsTable = new DataTable("#payments_table", {
    ajax: {
        url: `${window.location.origin}/payments/list`,
        data: function (d) {
            d.status = document.getElementById("filter-status")?.value || "";
            d.vehicle = document.getElementById("filter-vehicle")?.value || "";
            d.method = document.getElementById("filter-method")?.value || "";
            d.date_from =
                document.getElementById("filter-date-from")?.value || "";
            d.date_to = document.getElementById("filter-date-to")?.value || "";
        },
    },
    processing: true,
    serverSide: true,
    stateSave: true,
    columns: [
        { data: "id", title: "ID", width: "60px" },
        { data: "ticket_id", title: "Ticket ID" },
        { data: "plate_number", title: "Vehicle" },
        {
            data: "amount",
            title: "Amount (PHP)",
            render: (data) => `₱${parseFloat(data).toFixed(2)}`,
        },
        {
            data: "payment_method",
            title: "Method",
            render: (data) =>
                `${paymentMethodIcons[data] || "🔄"} ${data.charAt(0).toUpperCase() + data.slice(1)}`,
        },
        {
            data: "payment_time",
            title: "Payment Time",
            render: (data) => (data ? new Date(data).toLocaleString() : "—"),
        },
        {
            data: "status",
            title: "Status",
            render: (data) => {
                const key = (data ?? "").toLowerCase();
                const cfg = paymentStatusConfig[key] ?? {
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
                const isCancelled = row.status?.toLowerCase() === "cancelled";
                return `
                    <div class="flex items-center gap-2">
                        <button onclick="editPayment(${id})" class="text-blue-600 hover:text-blue-800" title="Edit Payment">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        ${
                            !isCancelled
                                ? `
                            <button onclick="cancelPayment(${id})" class="text-red-600 hover:text-red-800" title="Cancel Payment">
                                <i class="fa-solid fa-ban"></i>
                            </button>
                        `
                                : `
                            <button onclick="restorePayment(${id})" class="text-green-600 hover:text-green-800" title="Restore Payment">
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

// Apply filters button – use a unique name to avoid redeclaration
const paymentsApplyFiltersBtn = document.getElementById("apply-filters");
if (paymentsApplyFiltersBtn) {
    paymentsApplyFiltersBtn.addEventListener("click", () =>
        paymentsTable.ajax.reload(),
    );
}

// ========== Create / Edit logic ==========
let currentPaymentId = null;

window.openCreatePaymentModal = function () {
    currentPaymentId = null;
    const form = document.getElementById("payment-form");
    const idInput = document.getElementById("payment_id");
    if (form) form.reset();
    if (idInput) idInput.value = "";
    document.getElementById("payment_status").value = "pending";
    showModal("payment-modal");
};

window.editPayment = async function (id) {
    try {
        const res = await fetch(`${baseUrl}/payments/${id}`);
        if (!res.ok) throw new Error("Failed to fetch payment");
        const payment = await res.json();
        currentPaymentId = id;
        document.getElementById("payment_id").value = id;
        document.getElementById("ticket_id").value = payment.ticket_id;
        document.querySelector('input[name="amount"]').value = payment.amount;
        document.getElementById("payment_method").value =
            payment.payment_method;
        document.querySelector('input[name="payment_time"]').value =
            payment.payment_time ? payment.payment_time.slice(0, 16) : "";
        document.getElementById("payment_status").value = payment.status;
        showModal("payment-modal");
    } catch (err) {
        console.log(err);
        showError(err.message);
    }
};

window.submitPaymentForm = async function () {
    const id = document.getElementById("payment_id").value;
    const url = id ? `${baseUrl}/payments/${id}` : `${baseUrl}/payments`;
    const method = id ? "PUT" : "POST";

    const formData = {
        ticket_id: document.getElementById("ticket_id").value,
        amount: document.querySelector('input[name="amount"]').value,
        payment_method: document.getElementById("payment_method").value,
        payment_time: document.querySelector('input[name="payment_time"]')
            .value,
        status: document.getElementById("payment_status").value,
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
        hideModal("payment-modal");
        paymentsTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};

// ========== Cancel (soft delete) ==========
let paymentToCancel = null;

window.cancelPayment = function (id) {
    paymentToCancel = id;
    showModal("delete-modal");
};

window.confirmPaymentDelete = async function () {
    if (!paymentToCancel) return;
    try {
        const res = await fetch(
            `${baseUrl}/payments/delete/${paymentToCancel}`,
            {
                method: "PUT",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                    Accept: "application/json",
                },
            },
        );
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Cancellation failed");
        hideModal("delete-modal");
        paymentsTable.ajax.reload();
    } catch (err) {
        hideModal("delete-modal");
        showError(err.message);
    }
    paymentToCancel = null;
};

// ========== Restore (set status back to pending) ==========
window.restorePayment = async function (id) {
    if (!confirm("Restore this payment? It will become Pending again.")) return;

    try {
        const getRes = await fetch(`${baseUrl}/payments/${id}`);
        if (!getRes.ok) throw new Error("Failed to fetch payment data");
        const payment = await getRes.json();

        const updateRes = await fetch(`${baseUrl}/payments/${id}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
            body: JSON.stringify({
                ticket_id: payment.ticket_id,
                amount: payment.amount,
                payment_method: payment.payment_method,
                payment_time: payment.payment_time,
                status: "pending",
            }),
        });
        const data = await updateRes.json();
        if (!updateRes.ok) throw new Error(data.message || "Restore failed");
        paymentsTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};
