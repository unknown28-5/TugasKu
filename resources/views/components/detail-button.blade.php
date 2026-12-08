@props(['assignment', 'below' => false])

<span class="group relative inline-flex">
    <a href="{{ route('assignments.show', $assignment) }}"
       class="btn btn-circle btn-text btn-sm" aria-label="Lihat detail tugas">
        <x-icon name="chevron-down" class="size-5" />
    </a>
    <span class="pointer-events-none absolute z-10 whitespace-nowrap rounded-md bg-slate-800 px-2 py-1 text-xs text-white opacity-0 shadow transition group-hover:opacity-100 {{ $below ? 'top-full right-0 mt-1' : 'bottom-full left-1/2 mb-1 -translate-x-1/2' }}">
        Lihat detail tugas
    </span>
</span>