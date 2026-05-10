<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Sales Dashboard 📊
        </h2>
    </x-slot>

    <!-- CLEAN LIGHT BACKGROUND -->
    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto px-6">

            <!-- CARD -->
            <div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-200">

                <h1 class="text-2xl font-semibold text-gray-800 mb-6">
                    Monthly Sales Overview
                </h1>

                <!-- CHART -->
                <canvas id="salesChart"></canvas>

            </div>

        </div>

    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');

        const labels = @json($labels);
        const data = @json($data);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Monthly Sales',
                    data: data,

                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',

                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#3B82F6',
                }]
            },

            options: {
                responsive: true,

                plugins: {
                    legend: {
                        labels: {
                            color: '#374151'
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: '#6B7280'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#6B7280',
                            callback: function(value) {
                                return '₱' + value;
                            }
                        }
                    }
                }
            }
        });
    </script>

</x-app-layout>