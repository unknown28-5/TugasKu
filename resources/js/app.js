import './bootstrap';

import Alpine from 'alpinejs';

// Hitung mundur sisa waktu. Dipakai di kartu tugas:
// x-data="countdown('2026-12-10T23:59:00+07:00')"
Alpine.data('countdown', (deadline) => ({
    label: '',
    level: 'badge-neutral',
    timer: null,

    init() {
        this.update();
        this.timer = setInterval(() => this.update(), 15000);
    },

    destroy() {
        clearInterval(this.timer);
    },

    update() {
        const diff = new Date(deadline).getTime() - Date.now();
        const abs = Math.abs(diff);

        const days = Math.floor(abs / 86400000);
        const hours = Math.floor((abs % 86400000) / 3600000);
        const minutes = Math.floor((abs % 3600000) / 60000);

        let text;
        if (days > 0) {
            text = `${days} hari ${hours} jam`;
        } else if (hours > 0) {
            text = `${hours} jam ${minutes} menit`;
        } else if (minutes > 0) {
            text = `${minutes} menit`;
        } else {
            text = 'kurang dari 1 menit';
        }

        if (diff < 0) {
            // lewat deadline
            this.label = `Terlambat ${text}`;
            this.level = 'badge-error';
        } else if (diff <= 3 * 86400000) {
            // hitung mundur dimulai 3 hari sebelum deadline
            this.label = `Sisa ${text}`;
            this.level = diff <= 3 * 3600000 ? 'badge-error' : (diff <= 86400000 ? 'badge-warning' : 'badge-info');
        } else {
            // masih lebih dari 3 hari: tidak ada hitung mundur
            this.label = '';
            this.level = 'badge-neutral';
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();