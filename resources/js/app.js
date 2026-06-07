import 'bootstrap';
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);

document.addEventListener('DOMContentLoaded', function () {
    const charts = document.querySelectorAll('[data-chart]');
    charts.forEach(el => {
        const type = el.dataset.chart;
        const labels = JSON.parse(el.dataset.labels || '[]');
        const values = JSON.parse(el.dataset.values || '[]');
        const bgColors = JSON.parse(el.dataset.bgColors || '[]');

        new Chart(el, {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: bgColors.length ? bgColors : [
                        '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
                        '#ec4899', '#06b6d4', '#84cc16', '#f97316', '#6366f1'
                    ],
                    borderWidth: 1,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 16, usePointStyle: true }
                    }
                }
            }
        });
    });

    const barCharts = document.querySelectorAll('[data-chart-bar]');
    barCharts.forEach(el => {
        const labels = JSON.parse(el.dataset.labels || '[]');
        const values = JSON.parse(el.dataset.values || '[]');
        const label = el.dataset.label || '';

        new Chart(el, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: values,
                    backgroundColor: '#3b82f6',
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });

    document.querySelectorAll('[data-confirm]').forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!confirm(this.dataset.confirm || 'Are you sure?')) {
                e.preventDefault();
            }
        });
    });

    document.querySelectorAll('.notification-mark-read').forEach(btn => {
        btn.addEventListener('click', function () {
            fetch(this.dataset.url, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content } })
                .then(() => { this.closest('.notification-item')?.classList.add('opacity-50'); });
        });
    });

    document.querySelectorAll('.expense-approve').forEach(btn => {
        btn.addEventListener('click', function () {
            fetch(this.dataset.url, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content } })
                .then(() => { window.location.reload(); });
        });
    });

    document.querySelectorAll('.expense-reject').forEach(btn => {
        btn.addEventListener('click', function () {
            const reason = prompt('Rejection reason:');
            if (reason) {
                fetch(this.dataset.url, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content, 'Content-Type': 'application/json' }, body: JSON.stringify({ reason }) })
                    .then(() => { window.location.reload(); });
            }
        });
    });
});
