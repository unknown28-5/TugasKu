@props(['assignment'])

<span class="group relative inline-flex">
    <button type="button" @click="show(@js($assignment->preview_data))"
            class="btn btn-circle btn-text btn-xs" aria-label="Lihat tugas">
        <x-icon name="eye" class="size-4" />
    </button>
    <span class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-1 -translate-x-1/2 whitespace-nowrap rounded-md bg-slate-800 px-2 py-1 text-xs text-white opacity-0 shadow transition group-hover:opacity-100">
        Lihat tugas
    </span>
</span>