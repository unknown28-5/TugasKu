@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
    <div class="card mx-auto max-w-3xl">
        <div class="card-body gap-6 lg:p-8">

            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-sm text-base-content/60">{{ $assignment->course_name }}</p>
                    <h2 class="text-2xl font-extrabold">{{ $assignment->title }}</h2>
                </div>
                <span class="badge badge-soft {{ $assignment->status_class }}">{{ $assignment->status_label }}</span>
            </div>

            <dl class="grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-base-content/60">Deadline</dt>
                    <dd class="font-semibold">{{ $assignment->deadline->translatedFormat('l, d F Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-base-content/60">Prioritas</dt>
                    <dd class="flex items-center gap-2 font-semibold">
                        <span class="size-2.5 rounded-full {{ $assignment->priority_dot_class }}"></span>
                        {{ ucfirst($assignment->priority) }}
                    </dd>
                </div>
                @if ($assignment->lecturer)
                    <div>
                        <dt class="text-base-content/60">Dosen</dt>
                        <dd class="font-semibold">{{ $assignment->lecturer }}</dd>
                    </div>
                @endif
                @if ($assignment->is_done)
                    <div>
                        <dt class="text-base-content/60">Diselesaikan</dt>
                        <dd class="font-semibold">{{ $assignment->completed_at->translatedFormat('d F Y, H:i') }}</dd>
                    </div>
                @endif
            </dl>

            @if ($assignment->description)
                <div>
                    <p class="mb-1 text-sm text-base-content/60">Keterangan</p>
                    <p class="whitespace-pre-line">{{ $assignment->description }}</p>
                </div>
            @endif

            {{-- Lampiran --}}
            @if ($assignment->document_path || $assignment->images)
                <div class="space-y-4 border-t border-base-content/10 pt-5">
                    <p class="flex items-center gap-2 font-bold">
                        <x-icon name="paper-clip" class="size-5" /> Lampiran
                    </p>

                    @if ($assignment->document_path)
                        <div class="flex items-center justify-between gap-3 rounded-box bg-base-200 p-3">
                            <span class="flex min-w-0 items-center gap-2 text-sm">
                                <x-icon name="document-text" class="size-5 shrink-0" />
                                <span class="truncate">{{ $assignment->document_name }}</span>
                            </span>
                            <a href="{{ route('assignments.document', $assignment) }}" target="_blank" class="btn btn-primary btn-sm shrink-0">
                                <x-icon name="arrow-down-tray" class="size-4" /> Buka
                            </a>
                        </div>
                    @endif

                    @if ($assignment->images)
                        {{-- Galeri foto: klik untuk memperbesar (Alpine.js) --}}
                        <div x-data="{ open: false, src: '' }">
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach ($assignment->images as $i => $path)
                                    <button type="button"
                                            @click="src = '{{ route('assignments.image', [$assignment, $i]) }}'; open = true">
                                        <img src="{{ route('assignments.image', [$assignment, $i]) }}" alt="Foto {{ $i + 1 }}"
                                             class="aspect-video w-full rounded-lg object-cover transition hover:opacity-80">
                                    </button>
                                @endforeach
                            </div>

                            <div x-show="open" x-cloak x-transition.opacity
                                 @click="open = false" @keydown.escape.window="open = false"
                                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
                                <img :src="src" alt="" class="max-h-full max-w-full rounded-lg">
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <div class="card-actions border-t border-base-content/10 pt-5">
                <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-warning btn-soft">
                    <x-icon name="pencil" class="size-4" /> Edit
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-text">Kembali</a>
            </div>
        </div>
    </div>
@endsection