<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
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
        ];
    }

    // Daftar mata kuliah yang pernah diketik, untuk saran otomatis di form
    private function courseNames(Request $request)
    {
        return $request->user()->assignments()->distinct()->orderBy('course_name')->pluck('course_name');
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

        $request->user()->assignments()->create($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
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

        $assignment->update($request->validate($this->rules()));

        return redirect()->route('assignments.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        $this->authorizeOwner($assignment);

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
}