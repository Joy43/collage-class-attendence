import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const dataEl = document.getElementById('dashboard-data');
if (dataEl) {
    const data = JSON.parse(dataEl.textContent);

    Chart.defaults.color = '#86868B';
    Chart.defaults.borderColor = '#D2D2D7';
    Chart.defaults.font.family = "-apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Plus Jakarta Sans', system-ui, sans-serif";

    const legend = (padding, extra = {}) => ({
        position: 'bottom',
        labels: {
            padding,
            usePointStyle: true,
            boxWidth: 8,
            color: '#86868B',
            ...extra,
        },
    });

    const trendCanvas = document.getElementById('trendChart');
    if (trendCanvas) {
        new Chart(trendCanvas, {
            type: 'line',
            data: {
                labels: data.trend.labels,
                datasets: [
                    {
                        label: 'Present',
                        data: data.trend.present,
                        borderColor: '#34C759',
                        backgroundColor: 'rgba(52, 199, 89, 0.12)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#34C759',
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#0071E3',
                    },
                    {
                        label: 'Absent',
                        data: data.trend.absent,
                        borderColor: '#FF3B30',
                        backgroundColor: 'rgba(255, 59, 48, 0.10)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#FF3B30',
                        pointHoverRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: legend(16) },
                scales: {
                    x: {
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: { color: '#86868B' },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: { stepSize: 1, color: '#86868B' },
                    },
                },
            },
        });
    }

    const total = data.today.reduce((sum, s) => sum + s.count, 0);
    const pieCanvas = document.getElementById('pieChart');

    if (pieCanvas) {
        new Chart(pieCanvas, {
            type: 'doughnut',
            data: {
                labels: total ? data.today.map((s) => s.label) : ['No Data'],
                datasets: [
                    {
                        data: total ? data.today.map((s) => s.count) : [1],
                        backgroundColor: total
                            ? data.today.map((s) => s.color)
                            : ['rgba(0, 0, 0, 0.08)'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF',
                        hoverOffset: 4,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: legend(14, { font: { size: 11 } }),
                },
            },
        });
    }
}
