import Alpine from 'alpinejs';
import QRCode from 'qrcode';
import {
    ArcElement,
    CategoryScale,
    Chart,
    DoughnutController,
    Filler,
    LinearScale,
    LineController,
    LineElement,
    PointElement,
    Tooltip,
} from 'chart.js';

Chart.register(LineController, LineElement, PointElement, LinearScale, CategoryScale, Filler, Tooltip, DoughnutController, ArcElement);
Chart.defaults.font.family = "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif";
Chart.defaults.color = '#64748b';

const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');
window.rupiah = rupiah;

// QR code: <canvas data-qr="KODE">
function renderQr(root = document) {
    root.querySelectorAll('canvas[data-qr]').forEach((canvas) => {
        QRCode.toCanvas(canvas, canvas.dataset.qr, {
            width: Number(canvas.dataset.size || 220),
            margin: 1,
            color: { dark: '#1e1b4b', light: '#ffffff' },
        });
    });
}

window.downloadQr = (id, nama) => {
    const link = document.createElement('a');
    link.download = `${nama}.png`;
    link.href = document.getElementById(id).toDataURL('image/png');
    link.click();
};

// Grafik: <canvas data-chart='{"type": "...", ...}'>
function renderCharts() {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        const cfg = JSON.parse(canvas.dataset.chart);
        const ctx = canvas.getContext('2d');

        if (cfg.type === 'line') {
            const gradient = ctx.createLinearGradient(0, 0, 0, canvas.parentElement.clientHeight || 280);
            gradient.addColorStop(0, 'rgba(101, 34, 242, 0.28)');
            gradient.addColorStop(1, 'rgba(101, 34, 242, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: cfg.labels,
                    datasets: [{
                        data: cfg.data,
                        borderColor: '#6522f2',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        cubicInterpolationMode: 'monotone',
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#6522f2',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 3,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: false,
                            callbacks: { label: (c) => rupiah(c.parsed.y) },
                        },
                    },
                    scales: {
                        x: { grid: { display: false }, border: { display: false } },
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: { color: 'rgba(148, 163, 184, 0.15)' },
                            ticks: { callback: (v) => (v >= 1000 ? `${v / 1000}rb` : v) },
                        },
                    },
                },
            });
        }

        if (cfg.type === 'doughnut') {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: cfg.labels,
                    datasets: [{
                        data: cfg.data,
                        backgroundColor: ['#f59e0b', '#0ea5e9', '#6522f2', '#10b981', '#f43f5e'],
                        borderWidth: 0,
                        hoverOffset: 8,
                    }],
                },
                options: {
                    cutout: '72%',
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: { backgroundColor: '#0f172a', padding: 10, cornerRadius: 10 },
                    },
                },
            });
        }
    });
}

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    renderQr();
    renderCharts();
});
