import Alpine from 'alpinejs';
import QRCode from 'qrcode';
import {
    ArcElement,
    BarController,
    BarElement,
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

Chart.register(BarController, BarElement, LineController, LineElement, PointElement, LinearScale, CategoryScale, Filler, Tooltip, DoughnutController, ArcElement);
Chart.defaults.font.family = "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif";
Chart.defaults.font.size = 11;
Chart.defaults.color = '#64748b';

const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');
window.rupiah = rupiah;

// QR code: <canvas data-qr="KODE">
function renderQr(root = document) {
    root.querySelectorAll('canvas[data-qr]').forEach((canvas) => {
        QRCode.toCanvas(canvas, canvas.dataset.qr, {
            width: Number(canvas.dataset.size || 220),
            margin: 1,
            color: { dark: '#0c1a4b', light: '#ffffff' },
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
            gradient.addColorStop(0, 'rgba(37, 82, 235, 0.28)');
            gradient.addColorStop(1, 'rgba(37, 82, 235, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: cfg.labels,
                    datasets: [{
                        data: cfg.data,
                        borderColor: '#2552eb',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        cubicInterpolationMode: 'monotone',
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#2552eb',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 3,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        tooltip: {
                            backgroundColor: '#0c1a4b',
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

        if (cfg.type === 'bar') {
            const max = Math.max(...cfg.data);
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: cfg.labels,
                    datasets: [{
                        data: cfg.data,
                        backgroundColor: cfg.data.map((v, i) => (i === cfg.data.length - 1 ? '#fbbf24' : (v === max ? '#2552eb' : 'rgba(37, 82, 235, 0.22)'))),
                        hoverBackgroundColor: '#2552eb',
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 34,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            backgroundColor: '#0c1a4b',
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
                        backgroundColor: ['#f59e0b', '#0ea5e9', '#2552eb', '#10b981', '#f43f5e'],
                        borderWidth: 0,
                        hoverOffset: 8,
                    }],
                },
                options: {
                    cutout: '72%',
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: { backgroundColor: '#0c1a4b', padding: 10, cornerRadius: 10 },
                    },
                },
            });
        }
    });
}

// Elemen .reveal muncul saat masuk layar
function initReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    items.forEach((el) => io.observe(el));
}

// Angka berjalan: <span data-count="120">
function initCounters() {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('[data-count]').forEach((el) => {
        const target = Number(el.dataset.count) || 0;
        if (reduce || target === 0) {
            el.textContent = target.toLocaleString('id-ID');
            return;
        }
        const start = performance.now();
        const durasi = 1400;
        const step = (now) => {
            const t = Math.min((now - start) / durasi, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = Math.round(target * eased).toLocaleString('id-ID');
            if (t < 1) requestAnimationFrame(step);
        };
        el.textContent = '0';
        requestAnimationFrame(step);
    });
}

// Scanner QR lewat kamera (halaman pengambilan). Library dimuat hanya saat dipakai.
Alpine.data('qrScanner', () => ({
    aktif: false,
    memuat: false,
    galat: null,
    scanner: null,

    async mulai() {
        this.galat = null;
        if (!window.isSecureContext || !navigator.mediaDevices) {
            this.galat = 'Kamera hanya bisa dipakai lewat HTTPS atau localhost.';
            return;
        }
        this.memuat = true;
        this.aktif = true;
        try {
            const { Html5Qrcode } = await import('html5-qrcode');
            await this.$nextTick();
            this.scanner = new Html5Qrcode('qr-reader', { verbose: false });
            await this.scanner.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: (w, h) => {
                        const sisi = Math.floor(Math.min(w, h) * 0.7);
                        return { width: sisi, height: sisi };
                    },
                },
                (teks) => this.terbaca(teks),
                () => {},
            );
        } catch (e) {
            this.aktif = false;
            const nama = e?.name || String(e);
            this.galat = /NotAllowed|Permission/i.test(nama)
                ? 'Izin kamera ditolak. Izinkan akses kamera di pengaturan browser.'
                : /NotFound|Overconstrained/i.test(nama)
                    ? 'Kamera tidak ditemukan di perangkat ini.'
                    : 'Kamera tidak bisa dibuka. Pastikan tidak sedang dipakai aplikasi lain.';
        } finally {
            this.memuat = false;
        }
    },

    async berhenti() {
        try {
            if (this.scanner?.isScanning) await this.scanner.stop();
            this.scanner?.clear();
        } catch (e) {
            // kamera sudah berhenti
        }
        this.scanner = null;
        this.aktif = false;
    },

    async terbaca(teks) {
        if (!this.aktif) return;
        await this.berhenti();
        this.$refs.kode.value = teks.trim().toUpperCase();
        if (navigator.vibrate) navigator.vibrate(80);
        this.$refs.form.requestSubmit();
    },

    destroy() {
        this.berhenti();
    },
}));

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    renderQr();
    renderCharts();
    initReveal();
    initCounters();
});
