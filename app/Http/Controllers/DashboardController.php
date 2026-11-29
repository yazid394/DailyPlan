<?php

namespace App\Http\Controllers;

use App\Models\RecurringSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the authenticated user's dashboard.
     */
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $today = Carbon::today();

        // Tugas yang jatuh hari ini, lengkap dengan kategori dan langkahnya.
        $todayTasks = $user->tasks()
            ->with(['category', 'subtasks'])
            ->whereDate('date', $today->toDateString())
            ->orderBy('is_completed', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        // Jadwal rutin hari ini. Pencocokan hari dipusatkan di model agar
        // konsisten dengan Kalender: 1 = Senin ... 7 = Minggu (dayOfWeekIso).
        $todayRecurrings = $user->recurringSchedules()
            ->with('category')
            ->get()
            ->filter(fn (RecurringSchedule $schedule): bool => $schedule->occursOn($today))
            ->sortBy(fn (RecurringSchedule $schedule): string => (string) $schedule->start_time)
            ->values();

        // Maksimal 4 deadline terdekat yang belum selesai.
        $upcomingDeadlines = $user->tasks()
            ->with('category')
            ->where('is_completed', false)
            ->whereDate('date', '>', $today->toDateString())
            ->orderBy('date', 'asc')
            ->limit(4)
            ->get();

        // Angka ringkasan juga dihitung dari database user yang login.
        $stats = [
            'total_today' => $todayTasks->count(),
            'completed_today' => $todayTasks->where('is_completed', true)->count(),
            'urgent_count' => $user->tasks()
                ->where('is_completed', false)
                ->whereDate('date', '<=', $today->copy()->addDays(2)->toDateString())
                ->count(),
        ];

        return view('dashboard', compact(
            'user',
            'todayTasks',
            'todayRecurrings',
            'upcomingDeadlines',
            'stats'
        ));
    }
}
