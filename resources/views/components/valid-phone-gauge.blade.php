<style>
    #gaugeValue {
        font-size: 1.8rem;
    }
</style>

<div class="card bg-dark text-white shadow-sm p-3 h-100">
    <div class="d-flex justify-content-between mb-2">
        <span class="text-white">Valid Phone Numbers</span>
        <i class="bi bi-three-dots text-muted"></i>
    </div>

    <div class="gauge-wrapper" style="position: relative; height: 150px; margin-top: 70px;">
        <canvas id="validPhoneGauge"></canvas>
    </div>

    <div class="text-center mt-2">
        <h3 id="gaugeValue" class="fw-bold">0%</h3>
        <div class="text-white small">Based on phone validation results</div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('validPhoneGauge');

        const percentage = 76.7; // Replace with dynamic value if needed
        const remaining = 100 - percentage;

        const gaugeChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [percentage, remaining],
                    backgroundColor: ['#22c55e', '#2c2c2c'],
                    borderWidth: 0,
                    cutout: '80%',
                    circumference: 180,
                    rotation: -90,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: { enabled: false },
                    legend: { display: false },
                }
            }
        });

        // Animate text value
        let current = 0;
        const target = percentage;
        const step = () => {
            if (current < target) {
                current += 1;
                document.getElementById('gaugeValue').innerText = `${current}%`;
                requestAnimationFrame(step);
            } else {
                document.getElementById('gaugeValue').innerText = `${percentage}%`;
            }
        };
        step();
    });
</script>
