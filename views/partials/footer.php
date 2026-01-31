    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js (only load if needed on specific pages) -->
    <?php if (!empty($loadCharts)): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Auto-initialize chart if a canvas with class 'sales-chart' exists
        document.addEventListener('DOMContentLoaded', function() {
            const chartCanvas = document.querySelector('canvas.sales-chart');
            if (chartCanvas) {
                // You can pass real data from PHP in dashboard.php like:
                // const salesData = <?= json_encode($weeklySalesData) ?>;
                new Chart(chartCanvas, {
                    type: 'line',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{
                            label: 'Daily Sales (₦)',
                            data: [12000, 19000, 15000, 22000, 18000, 25000, 20000],
                            borderColor: '#4361ee',
                            backgroundColor: 'rgba(67, 97, 238, 0.1)',
                            tension: 0.3,
                            fill: true,
                            pointRadius: 3
                        }]
                    },
                    options: {
                        plugins: { 
                            legend: { display: false } 
                        },
                        scales: { 
                            y: { 
                                beginAtZero: true, 
                                grid: { display: false } 
                            },
                            x: { 
                                grid: { display: false } 
                            }
                        },
                        maintainAspectRatio: false
                    }
                });
            }
        });
    </script>
    <?php endif; ?>

    <!-- Custom global JS (optional) -->
    <script>
        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.classList.add('fade');
                    setTimeout(() => alert.remove(), 150);
                }, 5000);
            });
        });
    </script>
</body>
</html>