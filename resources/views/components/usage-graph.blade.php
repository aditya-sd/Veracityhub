<style>
    canvas {
        max-width: 100%;
    }
</style>

<div class="card bg-dark text-white shadow-sm p-4 h-100">
    <div class="mb-3">
        <div class="text-white small">API Requests</div>
        <h3 class="mb-0">12,480</h3>
        <div class="text-success small">▲ +18.2% in the last 7 days</div>
    </div>

    <div style="position: relative; height: 250px;">
        <canvas id="usageGraph"></canvas>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('usageGraph');

        const usageChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jul 16', 'Jul 17', 'Jul 18', 'Jul 19', 'Jul 20', 'Jul 21', 'Jul 22'],
                datasets: [{
                    label: 'Requests',
                    data: [1200, 1550, 1400, 1780, 2100, 1950, 2500],
                    backgroundColor: '#22c55e',
                    borderRadius: 6,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#2a2a2a',
                        titleColor: '#fff',
                        bodyColor: '#ccc'
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#999',
                            font: { size: 12 }
                        },
                        grid: { display: false }
                    },
                    y: {
                        ticks: {
                            color: '#666',
                            font: { size: 12 }
                        },
                        grid: {
                            color: '#2f2f2f',
                            drawBorder: false
                        }
                    }
                }
            }
        });
    });

</script>
