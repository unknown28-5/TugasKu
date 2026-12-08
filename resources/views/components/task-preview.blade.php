{{-- Jendela pratinjau lampiran. Harus berada di dalam elemen ber-x-data="taskPreview()" --}}
<div x-show="open" x-cloak x-transition.opacity
     @click.self="close()" @keydown.escape.window="close()"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">

    <div class="card max-h-[90vh] w-full max-w-2xl overflow-y-auto shadow-2xl">
        <div class="card-body gap-4">

            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs text-base-content/60" x-text="task.course"></p>
                    <h3 class="text-lg font-bold" x-text="task.title"></h3>
                </div>
                <button type="button" @click="close()" class="btn btn-text btn-square btn-sm" aria-label="Tutup">
                    <x-icon name="x-mark" class="size-5" />
                </button>
            </div>

            {{-- Foto pertama --}}
            <div x-show="task.image" class="space-y-1">
                <img :src="task.image" alt="Foto tugas" class="w-full rounded-lg">
                <p x-show="task.imageCount > 1" class="text-xs text-base-content/60">
                    Menampilkan foto pertama dari <span x-text="task.imageCount"></span> foto.
                </p>
            </div>

            {{-- Dokumen --}}
            <div x-show="task.document" class="space-y-2 border-t border-base-content/10 pt-4">
                <p class="flex items-center gap-2 text-sm font-semibold">
                    <x-icon name="document-text" class="size-5" />
                    <span x-text="task.documentName"></span>
                </p>

                {{-- PDF: tampilkan halaman pertama --}}
                <div x-show="task.isPdf">
                    <p x-show="pdfState === 'loading'" class="text-sm text-base-content/60">Memuat halaman pertama...</p>
                    <p x-show="pdfState === 'error'" class="text-sm text-error">Pratinjau gagal dimuat. Gunakan tombol Buka dokumen.</p>
                    <canvas x-ref="pdfCanvas" x-show="pdfState === 'ready'"
                            class="w-full rounded-lg border border-base-content/10"></canvas>
                    <p x-show="pdfState === 'ready' && pdfPages > 1" class="mt-1 text-xs text-base-content/60">
                        Menampilkan halaman 1 dari <span x-text="pdfPages"></span> halaman.
                    </p>
                </div>

                {{-- DOC/DOCX tidak bisa dipratinjau di browser --}}
                <p x-show="!task.isPdf" class="text-sm text-base-content/60">
                    Pratinjau halaman hanya tersedia untuk file PDF. Gunakan tombol Buka dokumen untuk melihat isinya.
                </p>
            </div>

            <div class="card-actions justify-end border-t border-base-content/10 pt-4">
                <a x-show="task.document" :href="task.document" target="_blank" class="btn btn-soft btn-sm">
                    <x-icon name="arrow-down-tray" class="size-4" /> Buka dokumen
                </a>
                <a :href="task.detail" class="btn btn-primary btn-sm">Lihat detail lengkap</a>
            </div>
        </div>
    </div>
</div>