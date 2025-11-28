@extends('layouts.admin')

@section('title','Company Dashboard')
@section('nav.dashboard','active')

@push('styles')
    <style>
        /* Smaller chart heights on phones */
        @media (max-width: 576px){
            .chart-card{ min-height: 260px!important; }
            .kpi h4{ font-size: 1.15rem; }
        }

        /* Chart wrapper that matches Bootstrap 5 container max-widths */
        .chart-resp { width:100%; margin-inline:auto; }
        @media (min-width:576px){  .chart-resp{ max-width:540px; } }   /* sm */
        @media (min-width:768px){  .chart-resp{ max-width:720px; } }   /* md */
        @media (min-width:992px){  .chart-resp{ max-width:960px; } }   /* lg */
        @media (min-width:1200px){ .chart-resp{ max-width:1140px; } }  /* xl */
        @media (min-width:1400px){ .chart-resp{ max-width:1320px; } }  /* xxl */

        /* Make sure canvases never overflow their wrapper */
        .chart-resp canvas { display:block; max-width:100% !important; height:auto !important; }
    </style>
@endpush


@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h2 class="fw-bold mb-0">Company Dashboard</h2>
        {{-- Optional: quick date range on mobile (uses the global FP if you want) --}}
        <div class="d-flex d-sm-none align-items-center gap-2 w-100">
            <input id="activityDateMobile" class="form-control form-control-sm" placeholder="Date range">
        </div>
    </div>

    {{-- KPI row --}}
    <div class="row g-3 mb-3">
        {{-- 2-up on xs, 4-up on md+ --}}
        <div class="col-6 col-md-3">
            <div class="card card-soft p-3 kpi h-100">
                <div class="tiny text-muted">Balance</div>
                <div class="d-flex align-items-center">
                    <h4 class="mb-0">$12,450</h4><span class="dot ms-2"></span>
                </div>
                <div class="tiny text-success mt-1">+5.2% from last month</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-soft p-3 kpi h-100">
                <div class="tiny text-muted">API Calls</div>
                <div class="d-flex align-items-center">
                    <h4 class="mb-0">28,000</h4><span class="dot ms-2"></span>
                </div>
                <div class="tiny text-success mt-1">+12.1% from last month</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-soft p-3 kpi h-100">
                <div class="tiny text-muted">Success Rate</div>
                <div class="d-flex align-items-center">
                    <h4 class="mb-0">97.5%</h4><span class="dot ms-2"></span>
                </div>
                <div class="tiny text-danger mt-1">-0.3% from last month</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-soft p-3 kpi h-100">
                <div class="tiny text-muted">Spend</div>
                <div class="d-flex align-items-center">
                    <h4 class="mb-0">$1,230.50</h4><span class="dot ms-2"></span>
                </div>
                <div class="tiny text-success mt-1">+2.8% from last month</div>
            </div>
        </div>
    </div>

    {{-- Charts row --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-8">
            <div class="card card-soft chart-card p-3 h-100">
                <div class="h5 text-muted mb-2">API Calls Over Time</div>
                <div class="chart-resp"><canvas id="apiCallsLine"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card card-soft chart-card p-3 h-100">
                <div class="h5 text-muted mb-2">Product Usage</div>
                <div class="chart-resp"><canvas id="productUsagePie"></canvas></div>
            </div>
        </div>
    </div>

    {{-- Lower row --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-6">
            <div class="card card-soft p-3 chart-card h-100">
                <div class="h5 text-muted mb-2">Success vs Failure by Endpoint</div>
                <div class="chart-resp"><canvas id="endpointBars"></canvas></div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card card-soft p-3 h-100">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div class="h5 text-muted">Recent Activity</div>
                    {{-- Filters: side-by-side on md+, stacked on xs --}}
                    <div class="d-flex flex-wrap gap-2 w-100 w-sm-auto">
                        <input id="activityDate" class="form-control form-control-sm" placeholder="Oct 26, 2025 - Nov 25, 2025" style="max-width: 230px;">
                        <select class="form-select form-select-sm" style="max-width: 180px; min-width: 150px;">
                            <option>All Projects</option>
                        </select>
                        <select class="form-select form-select-sm" style="max-width: 160px; min-width: 140px;">
                            <option>All Types</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="activityTable" class="table table-striped table-hover align-middle mb-0" style="width:100%">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Project</th>
                            <th>Activity Type</th>
                            <th>Details</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>2025-11-25 10:05</td>
                            <td>Debt-Relief-Form</td>
                            <td>Recharge</td>
                            <td>Visa •••• 4242 charged $100</td>
                            <td><span class="pill up">OK</span></td>
                        </tr>
                        <tr>
                            <td>2025-11-25 09:22</td>
                            <td>Auto-Insurance-Hub</td>
                            <td>API</td>
                            <td>OTP sent x134</td>
                            <td><span class="pill degraded">Warn</span></td>
                        </tr>
                        <tr>
                            <td>2025-11-24 19:40</td>
                            <td>Debt-Relief-Form</td>
                            <td>User</td>
                            <td>New user invited: amanda@acme.co</td>
                            <td><span class="pill up">OK</span></td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div class="tiny text-muted mt-2">No activity found matching your criteria.</div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Date pickers
        flatpickr("#activityDate", { mode: "range", altInput: true, altFormat: "M j, Y", dateFormat: "Y-m-d" });
        flatpickr("#activityDateMobile", { mode: "range", altInput: true, altFormat: "M j, Y", dateFormat: "Y-m-d" });

        const commonOpts = {
            responsive: true,
            maintainAspectRatio: true,   // IMPORTANT: size follows wrapper width
            aspectRatio: 2,              // tweak if you want taller/shorter (e.g., 1.8 on mobile)
            plugins: { legend: { display: false } }
        };

        // DataTable (already using responsive bundle)
        const dt = new DataTable('#activityTable', {
            responsive: true,
            pageLength: 5,
            order: [[0, 'desc']],
            columnDefs: [
                // On very small screens, hide "Details" by default; tap to expand via Responsive child row.
                { targets: 3, responsivePriority: 200 }
            ]
        });

        // Charts (Chart.js auto-resizes with the container)
        const line = new Chart(document.getElementById('apiCallsLine'), {
            type: 'line',
            data: {
                labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
                datasets: [{
                    label: 'API Calls',
                    data: [21000,21500,23000,24000,25500,25800,28000],
                    borderColor: '#22c55e', //'#E76E50FF',
                    backgroundColor: 'rgba(34,197,94,.2)',
                    //backgroundColor: 'rgba(238,108,77,.1)',
                    tension: .35,
                    fill: true
                }]
            },
            options: { commonOpts, plugins:{legend:{display:false}}, maintainAspectRatio:true, scales:{y:{beginAtZero:false}} }
        });

        const pie = new Chart(document.getElementById('productUsagePie'), {
            type: 'doughnut',
            data: {
                labels: ['OTP','CNAM','Reverse Lookup','Identity Match'],
                // datasets: [{ data:[40,25,20,15], backgroundColor:['#0ea5e9','#22c55e','#6366f1','#f59e0b'] }]
                datasets: [{ data:[40,25,20,15], backgroundColor:['#22c55e','#209c4d','#1ded6a','#22c55e'] }]
            },
            options: { commonOpts, plugins:{legend:{position:'bottom'}}, cutout:'65%', maintainAspectRatio:true }
        });

        const bars = new Chart(document.getElementById('endpointBars'), {
            type: 'bar',
            data: {
                labels: ['OTP','Reverse Lookup','Identity','CNAM','Credit'],
                datasets: [
                    { label:'Success Rate', data:[78,80,77,79,76], backgroundColor:'#22c55e' },
                    { label:'Failure Rate', data:[2,3,4,3,4], backgroundColor:'#E76E50FF' }
                ]
            },
            options: {
                commonOpts,
                maintainAspectRatio:true,
                scales:{ y:{ beginAtZero:true, ticks:{ stepSize:25 } } },
                plugins:{ legend:{ position:'bottom' } }
            }
        });
    </script>
@endpush
