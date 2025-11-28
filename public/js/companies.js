document.addEventListener("DOMContentLoaded", function () {

    // ---- Dummy Data ----
    const companies = [
    { id: 1, name: "VeracityHub LLC ", status: "active", plan: "Pro", balance: 249.50, admin: "admin@veracityhub.com" },
    { id: 2, name: "DataSync Corporation", status: "inactive", plan: "Basic", balance: 75.00, admin: "owner@datasync.io" },
    { id: 3, name: "Global Insights Inc.", status: "active", plan: "Enterprise", balance: 999.99, admin: "ceo@globalinsights.com" },
    { id: 4, name: "SkyRoute Technologies", status: "active", plan: "Pro", balance: 412.20, admin: "tech@skyroute.com" },
    { id: 5, name: "PrimeData Metrics", status: "inactive", plan: "Basic", balance: 58.75, admin: "support@primedata.io" },
    { id: 6, name: "CloudWave Systems", status: "active", plan: "Enterprise", balance: 1299.00, admin: "admin@cloudwave.ai" },
    { id: 7, name: "NextGen Analytics", status: "active", plan: "Pro", balance: 320.00, admin: "contact@nextgen.co" },
    { id: 8, name: "BlueShield Networks", status: "inactive", plan: "Free", balance: 0.00, admin: "info@blueshield.net" },
    { id: 9, name: "OptiCore Solutions", status: "active", plan: "Basic", balance: 95.10, admin: "admin@opticore.io" },
    { id: 10, name: "PulseAI Research Labs", status: "active", plan: "Enterprise", balance: 1875.50, admin: "ceo@pulseai.com" },
    { id: 11, name: "SecureGate CyberSystems", status: "inactive", plan: "Pro", balance: 120.40, admin: "security@sgcyber.com" },
    { id: 12, name: "Vertex Cloud Ops", status: "active", plan: "Basic", balance: 64.00, admin: "ops@vertexcloud.dev" }
];


    let pendingToggle = null; // store which toggle is changing

    // ---- Render Function ----
    function renderTable() {
        let html = "";

        companies.forEach(c => {
            html += `
                <tr>
                    <td class="fw-semibold" style="white-space: nowrap;">${c.name}</td>

                    <td>
                        <div class="form-check form-switch">
                            <input 
                                class="form-check-input status-toggle" 
                                type="checkbox" 
                                data-id="${c.id}"
                                ${c.status === "active" ? "checked" : ""}
                            >
                        </div>
                    </td>

                    <td>${c.plan}</td>
                    <td>$${c.balance.toFixed(2)}</td>
                    <td>${c.admin}</td>

                    <td class="text-nowrap align-items-center gap-2">
                        <a href="/superAdmin/companies/${c.id}" class="btn btn-info py-0 px-2 btn-sm">View</a>
                    </td>
                </tr>
            `;
        });

        document.getElementById("companyRows").innerHTML = html;

        attachToggleEvents();
    }

    // ---- Toggle + Show Modal ----
    function attachToggleEvents() {
        document.querySelectorAll(".status-toggle").forEach(toggle => {
            toggle.addEventListener("change", function () {

                const id = parseInt(this.getAttribute("data-id"));
                const company = companies.find(c => c.id === id);

                if (this.checked) {
                    // direct ACTIVE — no modal needed
                    company.status = "active";
                    return renderTable();
                }

                // Store toggle reference so we can revert it if needed
                pendingToggle = this;

                // Open Bootstrap Modal
                const modal = new bootstrap.Modal(document.getElementById("statusConfirmModal"));
                modal.show();
            });
        });
    }

    // ---- Modal Buttons ----
    document.getElementById("confirmStatus").addEventListener("click", function () {

        const id = parseInt(pendingToggle.getAttribute("data-id"));
        const company = companies.find(c => c.id === id);

        company.status = "inactive";

        bootstrap.Modal.getInstance(document.getElementById("statusConfirmModal")).hide();

        renderTable();
    });

    document.getElementById("cancelStatus").addEventListener("click", function () {
        // revert switch back to ON
        pendingToggle.checked = true;

        bootstrap.Modal.getInstance(document.getElementById("statusConfirmModal")).hide();
    });

    // ---- Initial Render ----
    renderTable();

});
