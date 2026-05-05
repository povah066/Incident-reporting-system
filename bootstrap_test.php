<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bootstrap 5 Test</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Bootstrap 5 & Chart.js Test</h2>

    <!-- Bootstrap Button Test -->
    <div class="text-center mb-4">
        <button class="btn btn-primary btn-lg">Bootstrap 5 Button</button>
    </div>

    <!-- Chart.js Test -->
    <canvas id="testChart" width="400" height="200"></canvas>
</div>

<script>
const ctx = document.getElementById('testChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Red', 'Blue', 'Green', 'Yellow'],
        datasets: [{
            label: 'Sample Data',
            data: [12, 19, 8, 15],
            backgroundColor: ['red','blue','green','yellow']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true }
        }
    }
});
</script>

</body>
</html>
