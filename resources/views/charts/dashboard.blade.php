
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f5f9;
            color: #252535;
        }

        .dashboard {
            max-width: 1000px;
            margin: auto;
        }

        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
            height: 400px;
        }

        h1 {
            margin-bottom: 8px;
        }

        p {
            color: #777;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

    <div class="dashboard">
        <h1>Sales Dashboard</h1>
        <p>Monthly revenue and orders fetched from a CSV file.</p>

        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <script>
        // Receive CSV data from Laravel
        const salesData = @json($salesData);

        // Extract values for the chart
        const months = salesData.map(item => item.month);
        const revenue = salesData.map(item => item.revenue);
        const orders = salesData.map(item => item.orders);

        // Build the chart
        new Chart(document.getElementById('salesChart'), {
            type: 'bar',

            data: {
                labels: months,

                datasets: [
                    {
                        label: 'Revenue',
                        data: revenue,
                        backgroundColor: '#8136B1',
                        borderRadius: 6
                    },
                    {
                        label: 'Orders',
                        data: orders,
                        backgroundColor: '#36A2EB',
                        borderRadius: 6
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    </script>

</body>
</html>
