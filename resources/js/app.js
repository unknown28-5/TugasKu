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
            this.label = `Terlambat ${text}`;
            this.level = 'badge-error';
        } else if (diff <= 3 * 86400000) {
            this.label = `Sisa ${text}`;
            this.level = diff <= 3 * 3600000 ? 'badge-error' : (diff <= 86400000 ? 'badge-warning' : 'badge-info');
        } else {
            this.label = '';
            this.level = 'badge-neutral';
        }
    },
}));

// Pratinjau lampiran: foto pertama dan halaman pertama dokumen (PDF)
Alpine.data('taskPreview', () => ({
    open: false,
    task: {},
    pdfState: 'idle', // idle | loading | ready | error
    pdfPages: 0,

    show(task) {
        this.task = task;
        this.pdfState = 'idle';
        this.pdfPages = 0;
        this.open = true;

        if (task.document && task.isPdf) {
            this.$nextTick(() => this.renderPdf(task.document));
        }
    },

    close() {
        this.open = false;
    },

    async renderPdf(url) {
        this.pdfState = 'loading';

        try {
            const pdfjs = await import('pdfjs-dist');
            const worker = (await import('pdfjs-dist/build/pdf.worker.min.mjs?url')).default;
            pdfjs.GlobalWorkerOptions.workerSrc = worker;

            const pdf = await pdfjs.getDocument(url).promise;
            this.pdfPages = pdf.numPages;

            // Hanya halaman pertama yang digambar
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 1.3 });

            const canvas = this.$refs.pdfCanvas;
            canvas.width = viewport.width;
            canvas.height = viewport.height;

            await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;

            this.pdfState = 'ready';
        } catch (error) {
            console.error(error);
            this.pdfState = 'error';
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();