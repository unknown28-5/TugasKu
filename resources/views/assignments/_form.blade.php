<div class="space-y-5">

    <div>
        <label for="course_name" class="label-text font-semibold">Mata Kuliah</label>
        <input id="course_name" type="text" name="course_name" list="course-list" autocomplete="off"
               value="{{ old('course_name', $assignment?->course_name) }}"
               class="input @error('course_name') is-invalid @enderror" placeholder="Contoh: Framework Programming">
        <datalist id="course-list">
            @foreach ($courses as $course)
                <option value="{{ $course }}"></option>
            @endforeach
        </datalist>
        @error('course_name') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="title" class="label-text font-semibold">Judul Tugas</label>
        <input id="title" type="text" name="title" value="{{ old('title', $assignment?->title) }}"
               class="input @error('title') is-invalid @enderror" placeholder="Contoh: Tugas Pra-UAS Laravel">
        @error('title') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="deadline" class="label-text font-semibold">Deadline</label>
            <input id="deadline" type="datetime-local" name="deadline"
                   value="{{ old('deadline', $assignment?->deadline?->format('Y-m-d\TH:i')) }}"
                   class="input @error('deadline') is-invalid @enderror">
            @error('deadline') <span class="helper-text text-error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="priority" class="label-text font-semibold">Prioritas</label>
            <select id="priority" name="priority" class="select @error('priority') is-invalid @enderror">
                @foreach (['tinggi' => 'Tinggi', 'sedang' => 'Sedang', 'rendah' => 'Rendah'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('priority', $assignment?->priority ?? 'sedang') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('priority') <span class="helper-text text-error">{{ $message }}</span> @enderror
        </div>
    </div>

    <div>
        <label for="lecturer" class="label-text font-semibold">
            Nama Dosen <span class="font-normal text-base-content/50">(opsional)</span>
        </label>
        <input id="lecturer" type="text" name="lecturer" value="{{ old('lecturer', $assignment?->lecturer) }}"
               class="input @error('lecturer') is-invalid @enderror">
        @error('lecturer') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="description" class="label-text font-semibold">
            Keterangan <span class="font-normal text-base-content/50">(opsional)</span>
        </label>
        <textarea id="description" name="description" rows="4"
                  class="textarea @error('description') is-invalid @enderror">{{ old('description', $assignment?->description) }}</textarea>
        @error('description') <span class="helper-text text-error">{{ $message }}</span> @enderror
    </div>

    {{-- ===== LAMPIRAN ===== --}}
    <div class="space-y-5 border-t border-base-content/10 pt-5">
        <p class="flex items-center gap-2 font-bold">
            <x-icon name="paper-clip" class="size-5" /> Lampiran
            <span class="text-xs font-normal text-base-content/50">(opsional, untuk mengecek isi tugas)</span>
        </p>
    
        <div class="alert alert-soft alert-info flex items-start gap-2 text-sm" role="alert">
            <x-icon name="eye" class="size-5 shrink-0" />
            <span>
                Pratinjau lewat ikon mata di beranda hanya tersedia untuk file <strong>PDF</strong> dan <strong>Foto</strong>.
                File DOC atau DOCX tetap bisa diunggah dan dibuka lewat tombol <strong>Buka dokumen</strong>.
            </span>
        </div>

        {{-- Dokumen --}}
        <div>
            <label for="document" class="label-text font-semibold">Dokumen tugas</label>

            @if ($assignment?->document_path)
                <div class="mb-2 flex items-center justify-between gap-3 rounded-box bg-base-200 p-3 text-sm">
                    <span class="flex min-w-0 items-center gap-2">
                        <x-icon name="document-text" class="size-5 shrink-0" />
                        <a href="{{ route('assignments.document', $assignment) }}" target="_blank" class="link truncate">{{ $assignment->document_name }}</a>
                    </span>
                    <label class="flex shrink-0 cursor-pointer items-center gap-2 text-error">
                        <input type="checkbox" name="remove_document" value="1" class="checkbox checkbox-error checkbox-sm"> Hapus
                    </label>
                </div>
                <p class="mb-2 text-xs text-base-content/60">Memilih file baru akan menggantikan dokumen ini.</p>
            @endif

            <input id="document" type="file" name="document" accept=".pdf,.doc,.docx"
                   class="input @error('document') is-invalid @enderror">
            <span class="helper-text">PDF, DOC, atau DOCX. Maksimal 5 MB. Pratinjau hanya untuk PDF.</span>
            @error('document') <span class="helper-text text-error">{{ $message }}</span> @enderror
        </div>

        {{-- Foto / screenshot --}}
        <div>
            <label for="images" class="label-text font-semibold">Foto atau screenshot (maks. 3)</label>

            @if ($assignment && $assignment->images)
                <div class="mb-3 grid grid-cols-3 gap-3">
                    @foreach ($assignment->images as $i => $path)
                        <div class="space-y-1 text-center text-xs">
                            <img src="{{ route('assignments.image', [$assignment, $i]) }}" alt=""
                                 class="aspect-video w-full rounded-lg object-cover">
                            <label class="flex cursor-pointer items-center justify-center gap-1 text-error">
                                <input type="checkbox" name="remove_images[]" value="{{ $i }}" class="checkbox checkbox-error checkbox-xs"> Hapus
                            </label>
                        </div>
                    @endforeach
                </div>
            @endif

            <input id="images" type="file" name="images[]" accept="image/*" multiple
                   class="input @error('images') is-invalid @enderror">
            <span class="helper-text">JPG, PNG, atau WEBP. Maksimal 2 MB per foto, total 3 foto.</span>
            @error('images') <span class="helper-text text-error">{{ $message }}</span> @enderror
            @foreach ($errors->get('images.*') as $messages)
                @foreach ($messages as $message)
                    <span class="helper-text text-error">{{ $message }}</span>
                @endforeach
            @endforeach
        </div>
    </div>
</div>

<div class="card-actions mt-8 border-t border-base-content/10 pt-6">
    <button type="submit" class="btn btn-primary">
        <x-icon name="check-circle" class="size-5" /> Simpan
    </button>
    <a href="{{ route('assignments.index') }}" class="btn btn-text">Batal</a>
</div>