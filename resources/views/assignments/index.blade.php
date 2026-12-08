@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<div x-data="taskPreview()">

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-extrabold">Daftar Tugas</h2>
            <p class="text-sm text-base-content/60">Kelola semua tugasmu: lihat lampiran, ubah, atau hapus.</p>
        </div>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="size-5" /> Tambah Tugas
        </a>
    </div>

    {{-- Filter prioritas --}}
    @php
        $filters = ['' => 'Semua', 'tinggi' => 'Tinggi', 'sedang' => 'Sedang', 'rendah' => 'Rendah'];
    @endphp
    <div class="mb-4 flex flex-wrap items-center gap-2">
        <span class="text-sm text-base-content/60">Prioritas:</span>
        @foreach ($filters as $value => $label)
            <a href="{{ route('assignments.index', $value ? ['priority' => $value] : []) }}"
               class="btn btn-sm {{ (string) $priority === (string) $value ? 'btn-primary' : 'btn-soft' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="card">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tugas</th>
                        <th>Deadline</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Lampiran</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($assignments as $assignment)
                        <tr class="row-hover {{ $assignment->is_done ? 'opacity-60' : '' }}">
                            <td>
                                <a href="{{ route('assignments.show', $assignment) }}" class="font-semibold hover:text-primary {{ $assignment->is_done ? 'line-through' : '' }}">{{ $assignment->title }}</a>
                                <p class="text-xs text-base-content/60">
                                    {{ $assignment->course_name }}@if ($assignment->lecturer) · {{ $assignment->lecturer }}@endif
                                </p>
                            </td>
                            <td class="whitespace-nowrap">{{ $assignment->deadline->translatedFormat('d M Y, H:i') }}</td>
                            <td><span class="badge badge-soft {{ $assignment->priority_class }}">{{ ucfirst($assignment->priority) }}</span></td>
                            <td>
                                <span class="badge badge-soft {{ $assignment->status_class }}"
                                      @if ($assignment->is_late_accepted) title="Dikumpulkan setelah deadline" @endif>
                                    {{ $assignment->status_label }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap">
                                @if ($assignment->has_attachments)
                                    <div class="flex items-center gap-1.5 text-xs text-base-content/60">
                                        <x-icon name="paper-clip" class="size-4" />
                                        <span>{{ $assignment->attachment_label }}</span>
                                        <x-preview-button :assignment="$assignment" />
                                    </div>
                                @else
                                    <span class="text-base-content/30">-</span>
                                @endif
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <x-detail-button :assignment="$assignment" />
                                <form method="POST" action="{{ route('assignments.toggle', $assignment) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    @if ($assignment->is_done)
                                        <button type="submit" class="btn btn-soft btn-sm" title="Batalkan selesai">
                                            <x-icon name="x-mark" class="size-4" /> Batal
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-success btn-soft btn-sm" title="Tandai selesai">
                                            <x-icon name="check-circle" class="size-4" /> Selesai
                                        </button>
                                    @endif
                                </form>
                                <a href="{{ route('assignments.edit', $assignment) }}" title="Edit" class="btn btn-circle btn-text btn-sm text-warning">
                                    <x-icon name="pencil" class="size-5" />
                                </a>
                                <x-confirm-delete :action="route('assignments.destroy', $assignment)" :name="$assignment->title" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-base-content/60">Belum ada tugas. Klik "Tambah Tugas" untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $assignments->links() }}</div>

    <x-task-preview />
</div>
@endsection