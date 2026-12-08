@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div x-data="taskPreview()">

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-extrabold">Halo, {{ auth()->user()->name }} 👋</h2>
            <p class="text-sm text-base-content/60">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="size-5" /> Tambah Tugas
        </a>
    </div>

    {{-- Kartu statistik (bisa diklik untuk memfilter) --}}
    @php
        $cards = [
            ['Total', $stats['total'], '', 'calendar', 'bg-secondary/10 text-secondary'],
            ['Belum selesai', $stats['belum'], 'belum', 'clock', 'bg-info/15 text-info'],
            ['Terlambat', $stats['terlambat'], 'terlambat', 'warning', 'bg-error/15 text-error'],
            ['Selesai', $stats['selesai'], 'selesai', 'check-circle', 'bg-success/15 text-success'],
            ['Diterima', $stats['diterima'], 'diterima', 'check-circle', 'bg-warning/20 text-warning'],
        ];
    @endphp

    <h3 class="mb-3 text-sm font-semibold tracking-wide text-base-content/50 uppercase">Statistik Tugas</h3>
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach ($cards as [$label, $value, $key, $icon, $color])
            <a href="{{ route('dashboard', $key ? ['status' => $key] : []) }}"
               class="card transition hover:-translate-y-0.5 hover:shadow-lg {{ $key !== '' && $status === $key ? 'ring-2 ring-primary' : '' }}">
                <div class="card-body flex-row items-center gap-3 p-4">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $color }}">
                        <x-icon :name="$icon" class="size-5" />
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">{{ $label }}</p>
                        <p class="text-2xl font-extrabold">{{ $value }}</p>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Filter: status, mata kuliah, deadline --}}
    <form method="GET" action="{{ route('dashboard') }}" class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <select name="status" class="select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (['belum' => 'Belum selesai', 'terlambat' => 'Terlambat', 'selesai' => 'Selesai', 'diterima' => 'Diterima'] as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="course" class="select" onchange="this.form.submit()">
            <option value="">Semua mata kuliah</option>
            @foreach ($courses as $name)
                <option value="{{ $name }}" @selected($course === $name)>{{ $name }}</option>
            @endforeach
        </select>

        <select name="deadline" class="select" onchange="this.form.submit()">
            <option value="">Semua deadline</option>
            @foreach (['hari-ini' => 'Hari ini', '3-hari' => '3 hari ke depan', 'minggu-ini' => 'Minggu ini', 'bulan-ini' => 'Bulan ini'] as $value => $label)
                <option value="{{ $value }}" @selected($deadline === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <a href="{{ route('dashboard') }}" class="btn btn-soft">Reset filter</a>
    </form>

    {{-- Tugas dikelompokkan per mata kuliah --}}
    <div class="mt-8 space-y-8">
        @forelse ($assignments as $courseName => $items)
            <section>
                <h3 class="mb-3 flex items-center gap-2 text-lg font-extrabold">
                    <span class="h-6 w-1.5 rounded-full bg-primary"></span>
                    {{ $courseName }}
                    <span class="badge badge-soft badge-secondary badge-sm">{{ $items->count() }} tugas</span>
                </h3>

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($items as $item)
                        <article class="card border-l-4 {{ $item->status_border_class }} {{ $item->is_done ? 'opacity-70' : '' }}">
                            <div class="card-body gap-3 p-5">

                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="font-bold {{ $item->is_done ? 'line-through' : '' }}">
                                        <a href="{{ route('assignments.show', $item) }}" class="hover:text-primary">{{ $item->title }}</a>
                                    </h4>
                                    <div class="-mt-1 -mr-2 shrink-0">
                                        <x-detail-button :assignment="$item" :below="true" />
                                    </div>
                                </div>

                                @if ($item->lecturer)
                                    <p class="flex items-center gap-1.5 text-xs text-base-content/60">
                                        <x-icon name="user" class="size-4" /> {{ $item->lecturer }}
                                    </p>
                                @endif

                                @if ($item->description)
                                    <p class="line-clamp-2 text-sm text-base-content/70">{{ $item->description }}</p>
                                @endif

                                <p class="flex items-center gap-1.5 text-sm">
                                    <x-icon name="calendar" class="size-4 text-base-content/50" />
                                    {{ $item->deadline->translatedFormat('d M Y, H:i') }}
                                </p>

                                {{-- Lampiran + ikon mata --}}
                                @if ($item->has_attachments)
                                    <div class="flex items-center gap-1.5 text-xs text-base-content/60">
                                        <x-icon name="paper-clip" class="size-4" />
                                        <span>{{ $item->attachment_label }}</span>
                                        <x-preview-button :assignment="$item" />
                                    </div>
                                @endif

                                {{-- Status / hitung mundur --}}
                                @if ($item->is_done)
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="badge badge-soft {{ $item->status_class }}">{{ $item->status_label }}</span>
                                        <span class="text-xs text-base-content/60">{{ $item->completed_at->translatedFormat('d M, H:i') }}</span>
                                    </div>
                                @else
                                    <div x-data="countdown('{{ $item->deadline->toIso8601String() }}')" class="flex">
                                        <span x-show="label" x-cloak x-text="label" :class="level" class="badge badge-soft"></span>
                                        <span x-show="!label" x-cloak class="badge badge-soft badge-neutral">Belum selesai</span>
                                    </div>
                                @endif

                                {{-- Baris bawah: prioritas di kiri, tombol selesai di kanan --}}
                                <div class="mt-1 flex items-center justify-between gap-3 border-t border-base-content/10 pt-3">
                                    <span class="flex items-center gap-1.5 text-xs text-base-content/60" title="Prioritas {{ ucfirst($item->priority) }}">
                                        <span class="size-2.5 rounded-full {{ $item->priority_dot_class }}"></span>
                                        Prioritas {{ ucfirst($item->priority) }}
                                    </span>

                                    <form method="POST" action="{{ route('assignments.toggle', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        @if ($item->is_done)
                                            <button type="submit" class="btn btn-soft btn-sm">
                                                <x-icon name="x-mark" class="size-4" /> Batal
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <x-icon name="check-circle" class="size-4" /> Selesai
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="card items-center p-12 text-center">
                <x-icon name="calendar" class="size-12 text-base-content/30" />
                <p class="mt-3 text-base-content/60">
                    Belum ada tugas yang cocok.
                    <a href="{{ route('assignments.create') }}" class="link link-primary">Tambah tugas</a>
                </p>
            </div>
        @endforelse
    </div>

    <x-task-preview />
</div>
@endsection