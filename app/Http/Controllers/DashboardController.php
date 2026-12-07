<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $now = now();

        // Empat status ini tidak saling tumpang tindih, jumlahnya sama dengan total
        $stats = [
            'total' => $user->assignments()->count(),
            'belum' => $user->assignments()->whereNull('completed_at')->where('deadline', '>=', $now)->count(),
            'terlambat' => $user->assignments()->whereNull('completed_at')->where('deadline', '<', $now)->count(),
            'selesai' => $user->assignments()->whereNotNull('completed_at')->whereColumn('completed_at', '<=', 'deadline')->count(),
            'diterima' => $user->assignments()->whereNotNull('completed_at')->whereColumn('completed_at', '>', 'deadline')->count(),
        ];

        $status = $request->query('status');
        $course = $request->query('course');
        $deadline = $request->query('deadline');

        $assignments = $user->assignments()
            // filter status
            ->when($status === 'belum', fn ($q) => $q->whereNull('completed_at')->where('deadline', '>=', $now))
            ->when($status === 'terlambat', fn ($q) => $q->whereNull('completed_at')->where('deadline', '<', $now))
            ->when($status === 'selesai', fn ($q) => $q->whereNotNull('completed_at')->whereColumn('completed_at', '<=', 'deadline'))
            ->when($status === 'diterima', fn ($q) => $q->whereNotNull('completed_at')->whereColumn('completed_at', '>', 'deadline'))
            // filter mata kuliah
            ->when($course, fn ($q) => $q->where('course_name', $course))
            // filter deadline
            ->when($deadline === 'hari-ini', fn ($q) => $q->whereDate('deadline', $now->toDateString()))
            ->when($deadline === '3-hari', fn ($q) => $q->whereBetween('deadline', [$now, $now->copy()->addDays(3)]))
            ->when($deadline === 'minggu-ini', fn ($q) => $q->whereBetween('deadline', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()]))
            ->when($deadline === 'bulan-ini', fn ($q) => $q->whereYear('deadline', $now->year)->whereMonth('deadline', $now->month))
            // yang belum selesai di atas, lalu urut deadline terdekat
            ->orderByRaw('completed_at is not null')
            ->orderBy('deadline')
            ->get()
            ->groupBy('course_name');

        $courses = $user->assignments()->distinct()->orderBy('course_name')->pluck('course_name');

        return view('dashboard', compact('stats', 'assignments', 'courses', 'status', 'course', 'deadline'));
    }
}