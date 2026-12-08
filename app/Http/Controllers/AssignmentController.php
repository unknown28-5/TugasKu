<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Filesystem\FilesystemAdapter;

class AssignmentController extends Controller
{
    private const MAX_IMAGES = 3;

    private const FIELDS = ['course_name', 'title', 'deadline', 'priority', 'lecturer', 'description'];

    // Tugas milik orang lain tampil 404, jadi data tiap pengguna terpisah
    private function authorizeOwner(Assignment $assignment): void
    {
        abort_unless((int) $assignment->user_id === (int) Auth::id(), 404);
    }

    private function rules(): array
    {
        return [
            'course_name' => 'required|string|max:100',
            'title' => 'required|string|max:150',
            'deadline' => 'required|date',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'lecturer' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'images' => 'nullable|array|max:3',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:6144',
            'remove_images' => 'nullable|array',
            'remove_document' => 'nullable|boolean',
        ];
    }

    // Daftar mata kuliah yang pernah diketik, untuk saran otomatis di form
    private function courseNames(Request $request)
    {
        return $request->user()->assignments()->distinct()->orderBy('course_name')->pluck('course_name');
    }

    // Mengurus dokumen dan foto: simpan yang baru, hapus yang dicentang
    private function handleAttachments(Request $request, array $data, ?Assignment $assignment = null): array
    {
        // ----- Foto -----
        $remove = array_map('intval', (array) $request->input('remove_images', []));
        $kept = [];
        $toDelete = [];

        foreach (($assignment?->images ?? []) as $index => $path) {
            if (in_array($index, $remove, true)) {
                $toDelete[] = $path;
            } else {
                $kept[] = $path;
            }
        }

        $newImages = $request->file('images', []);

        if (count($kept) + count($newImages) > self::MAX_IMAGES) {
            throw ValidationException::withMessages([
                'images' => 'Total foto maksimal ' . self::MAX_IMAGES . '. Hapus foto lama dulu jika ingin menambah.',
            ]);
        }

        foreach ($toDelete as $path) {
            Storage::disk('local')->delete($path);
        }

        foreach ($newImages as $file) {
            $kept[] = $file->store('assignments/images', 'local');
        }

        $data['images'] = $kept ?: null;

        // ----- Dokumen -----
        if ($assignment && $assignment->document_path && ($request->boolean('remove_document') || $request->hasFile('document'))) {
            Storage::disk('local')->delete($assignment->document_path);
            $data['document_path'] = null;
            $data['document_name'] = null;
        }

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $data['document_path'] = $file->store('assignments/documents', 'local');
            $data['document_name'] = $file->getClientOriginalName();
        }

        return $data;
    }

    public function index(Request $request)
    {
        $priority = $request->query('priority');

        $assignments = $request->user()->assignments()
            ->when(in_array($priority, ['rendah', 'sedang', 'tinggi']), fn ($query) => $query->where('priority', $priority))
            ->orderByRaw('completed_at is not null') // yang belum selesai di atas
            ->orderBy('deadline')
            ->paginate(10)
            ->withQueryString();

        return view('assignments.index', compact('assignments', 'priority'));
    }

    public function create(Request $request)
    {
        $courses = $this->courseNames($request);

        return view('assignments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $data = $this->handleAttachments($request, Arr::only($validated, self::FIELDS));

        $request->user()->assignments()->create($data);

        return redirect()->route('assignments.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show(Request $request, Assignment $assignment)
    {
        $this->authorizeOwner($assignment);

        // Tombol Kembali mengarah ke halaman asal (Beranda atau Daftar Tugas).
        // Kalau tidak jelas asalnya (dibuka langsung, direfresh, atau dari luar aplikasi), pakai Beranda.
        $previous = url()->previous();
        $back = ($previous !== $request->fullUrl() && str_starts_with($previous, url('/')))
            ? $previous
            : route('dashboard');

        return view('assignments.show', compact('assignment', 'back'));
    }

    public function edit(Request $request, Assignment $assignment)
    {
        $this->authorizeOwner($assignment);

        $courses = $this->courseNames($request);

        return view('assignments.edit', compact('assignment', 'courses'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $this->authorizeOwner($assignment);

        $validated = $request->validate($this->rules());

        $data = $this->handleAttachments($request, Arr::only($validated, self::FIELDS), $assignment);

        $assignment->update($data);

        return redirect()->route('assignments.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        $this->authorizeOwner($assignment);

        // Hapus juga file lampirannya
        if ($assignment->document_path) {
            Storage::disk('local')->delete($assignment->document_path);
        }

        foreach (($assignment->images ?? []) as $path) {
            Storage::disk('local')->delete($path);
        }

        $assignment->delete();

        return redirect()->route('assignments.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    // Tombol selesai / batal selesai
    public function toggle(Assignment $assignment)
    {
        $this->authorizeOwner($assignment);

        $assignment->update([
            'completed_at' => $assignment->is_done ? null : now(),
        ]);

        if (! $assignment->is_done) {
            $message = 'Status selesai dibatalkan.';
        } elseif ($assignment->is_late_accepted) {
            $message = 'Tugas ditandai selesai (diterima terlambat).';
        } else {
            $message = 'Tugas ditandai selesai.';
        }

        return back()->with('success', $message);
    }

    // Disk privat. Anotasi tipe di sini hanya untuk membantu editor
    private function privateDisk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk;
    }

    // Membuka dokumen lampiran (hanya pemilik)
    public function document(Assignment $assignment)
    {
        $this->authorizeOwner($assignment);

        $disk = $this->privateDisk();

        abort_unless($assignment->document_path && $disk->exists($assignment->document_path), 404);

        return $disk->response($assignment->document_path, $assignment->document_name);
    }

    // Menampilkan foto lampiran (hanya pemilik)
    public function image(Assignment $assignment, int $index)
    {
        $this->authorizeOwner($assignment);

        $disk = $this->privateDisk();
        $path = ($assignment->images ?? [])[$index] ?? null;

        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path);
    }
}