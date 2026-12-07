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
</div>

<div class="card-actions mt-8 border-t border-base-content/10 pt-6">
    <button type="submit" class="btn btn-primary">
        <x-icon name="check-circle" class="size-5" /> Simpan
    </button>
    <a href="{{ route('assignments.index') }}" class="btn btn-text">Batal</a>
</div>