document.addEventListener("DOMContentLoaded", function () {

    // ================= SALES =================
    const salesCanvas = document.getElementById('salesChart');

    if (salesCanvas) {
        const labels = JSON.parse(salesCanvas.dataset.labels);
        const values = JSON.parse(salesCanvas.dataset.values);

        const ctx = salesCanvas.getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(54, 162, 235, 0.5)');
        gradient.addColorStop(1, 'rgba(54, 162, 235, 0.05)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Sales',
                    data: values,
                    borderColor: '#36A2EB',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        backgroundColor: '#000',
                        titleColor: '#fff',
                        bodyColor: '#fff'
                    }
                }
            }
        });
    }

    // ================= USERS =================
    const usersCanvas = document.getElementById('usersChart');

    if (usersCanvas) {
        const labels = JSON.parse(usersCanvas.dataset.labels);
        const values = JSON.parse(usersCanvas.dataset.values);

        new Chart(usersCanvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Users',
                    data: values,
                    backgroundColor: [
                        '#4CAF50',
                        '#FF9800',
                        '#2196F3',
                        '#9C27B0',
                        '#F44336'
                    ],
                    borderRadius: 8
                }]
            },
            options: {
                plugins: {
                    tooltip: {
                        backgroundColor: '#222'
                    }
                }
            }
        });
    }

});