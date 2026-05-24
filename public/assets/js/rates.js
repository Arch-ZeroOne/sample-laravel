console.log("Rates JS loaded");

// Use existing global base from vehicles.js
// If not defined, fallback safely
const base = window.location.origin;

// ─── Status config for rates ─────────────────────────────────────
const rateStatusConfig = {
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
};

// DataTable initialization with filters
const ratesTable = new DataTable("#rates_table", {
    ajax: {
        url: `${base}/rates/list`,
        data: function (d) {
            d.status = document.getElementById("filter-status")?.value || "";
            d.type = document.getElementById("filter-type")?.value || "";
        },
    },
    processing: true,
    serverSide: true,
    stateSave: true,
    columns: [
        { data: "id", name: "id", title: "ID", width: "60px" },
        {
            data: "type",
            name: "type",
            title: "Rate Type",
            render: (data) =>
                `<span class="font-semibold text-gray-800">${escapeHtml(data)}</span>`,
        },
        {
            data: "price",
            name: "price",
            title: "Price (PHP)",
            render: (data) =>
                `<span class="font-mono">₱${parseFloat(data).toFixed(2)}</span>`,
        },
        {
            data: "status",
            name: "status",
            title: "Status",
            render: (data) => {
                const key = (data ?? "").toLowerCase();
                const cfg = rateStatusConfig[key] ?? {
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
                const isInactive = status === "inactive";
                const rateType = escapeHtml(row.type);
                const price = row.price;

                return `
                    <div class="flex items-center gap-2">
                        <button onclick="editRate(${id})" class="text-blue-600 hover:text-blue-800 transition" title="Edit Rate">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        ${
                            isInactive
                                ? `
                            <button onclick="restoreRate(${id}, '${rateType}', ${price})" class="text-green-600 hover:text-green-800 transition" title="Restore Rate">
                                <i class="fa-solid fa-undo-alt"></i>
                            </button>
                        `
                                : `
                            <button onclick="deactivateRate(${id})" class="text-red-600 hover:text-red-800 transition" title="Deactivate Rate">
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

// Helper to prevent XSS
function escapeHtml(str) {
    if (!str) return "";
    return str.replace(/[&<>]/g, function (m) {
        if (m === "&") return "&amp;";
        if (m === "<") return "&lt;";
        if (m === ">") return "&gt;";
        return m;
    });
}

// ========== Apply Filters ==========
(function () {
    const applyBtn = document.getElementById("apply-filters");
    if (applyBtn) {
        applyBtn.addEventListener("click", () => ratesTable.ajax.reload());
    }
})();

// ========== Create / Edit logic ==========
let currentRateId = null;

window.openCreateRateModal = function () {
    currentRateId = null;
    const form = document.getElementById("rate-form");
    const idInput = document.getElementById("rate_id");
    if (form) form.reset();
    if (idInput) idInput.value = "";
    const statusSelect = document.getElementById("rate_status");
    if (statusSelect) statusSelect.value = "active";
    showModal("rate-modal"); // Bladewind's global showModal
};

window.editRate = async function (id) {
    try {
        const res = await fetch(`${base}/rates/${id}`);
        if (!res.ok) throw new Error("Failed to fetch rate");
        const rate = await res.json();
        currentRateId = id;
        document.getElementById("rate_id").value = id;
        const typeInput = document.querySelector('input[name="type"]');
        const priceInput = document.querySelector('input[name="price"]');
        if (typeInput) typeInput.value = rate.type;
        if (priceInput) priceInput.value = rate.price;
        const statusSelect = document.getElementById("rate_status");
        if (statusSelect) statusSelect.value = rate.status ?? "active";
        showModal("rate-modal");
    } catch (err) {
        console.error(err);
        showError(err.message);
    }
};

window.submitRateForm = async function () {
    const id = document.getElementById("rate_id")?.value;
    const url = id ? `${base}/rates/${id}` : `${base}/rates`;
    const method = id ? "PUT" : "POST";

    const formData = {
        type: document.querySelector('input[name="type"]')?.value || "",
        price: document.querySelector('input[name="price"]')?.value || 0,
        status: document.getElementById("rate_status")?.value || "active",
    };

    try {
        const res = await fetch(url, {
            method,
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                )?.content,
            },
            body: JSON.stringify(formData),
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Operation failed");
        hideModal("rate-modal");
        ratesTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};

// ========== Deactivate ==========
let rateToDelete = null;

window.deactivateRate = function (id) {
    rateToDelete = id;
    showModal("delete-modal");
};

window.confirmRateDelete = async function () {
    if (!rateToDelete) return;
    try {
        const res = await fetch(`${base}/rates/delete/${rateToDelete}`, {
            method: "PUT",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                )?.content,
                Accept: "application/json",
            },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || "Deactivation failed");
        hideModal("delete-modal");
        ratesTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        hideModal("delete-modal");
        showError(err.message);
    }
    rateToDelete = null;
};

// ========== Restore ==========
window.restoreRate = async function (id, rateType, price) {
    if (!confirm("Restore this rate? It will become Active again.")) return;

    try {
        const updateRes = await fetch(`${base}/rates/restore/${id}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                )?.content,
            },
            body: JSON.stringify({
                type: rateType,
                price: price,
                status: "active",
            }),
        });
        const data = await updateRes.json();
        if (!updateRes.ok) throw new Error(data.message || "Restore failed");
        ratesTable.ajax.reload();
        showModal("success-modal");
    } catch (err) {
        showError(err.message);
    }
};
