import Chart from 'chart.js/auto';

// Monthly Revenue Chart
const revenueCanvas = document.getElementById('monthlyRevenueChart');

if (revenueCanvas) {
    new Chart(revenueCanvas, {
        type: 'line',
        data: {
            labels: JSON.parse(revenueCanvas.dataset.labels),
            datasets: [{
                label: 'Monthly Revenue (₹)',
                data: JSON.parse(revenueCanvas.dataset.values),
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true
        }
    });
}

// Monthly Orders Chart
const ordersCanvas = document.getElementById('monthlyOrdersChart');

if (ordersCanvas) {
    new Chart(ordersCanvas, {
        type: 'bar',
        data: {
            labels: JSON.parse(ordersCanvas.dataset.labels),
            datasets: [{
                label: 'Monthly Orders',
                data: JSON.parse(ordersCanvas.dataset.values),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });
}

// Best-Selling Products Chart
const productsCanvas = document.getElementById('bestSellingProductsChart');

if (productsCanvas) {
    new Chart(productsCanvas, {
        type: 'bar',
        data: {
            labels: JSON.parse(productsCanvas.dataset.labels),
            datasets: [{
                label: 'Products Sold',
                data: JSON.parse(productsCanvas.dataset.values),
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true
        }
    });
}