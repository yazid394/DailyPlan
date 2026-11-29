<?php

namespace App\Http\Controllers;

use App\Models\RecurringSchedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RecurringScheduleController extends Controller
{
    /**
     * Store a weekly recurring schedule for the authenticated user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            // 1 = Senin ... 7 = Minggu, sesuai Carbon::dayOfWeekIso.
            'day_of_week' => ['required', 'integer', Rule::in(range(1, 7))],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after_or_equal:start_time'],
        ]);

        // Auth::user() bertipe Authenticatable|null, jadi ambil dari Request
        // dan beri tahu IDE/static analyzer bahwa ini adalah App\Models\User.
        /** @var User $user */
        $user = $request->user();

        // Relasi hasMany yang mengisi user_id dari user yang login.
        $user->recurringSchedules()->create([
            'title' => $validated['title'],
            'day_of_week' => (int) $validated['day_of_week'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]);

        return redirect()
            ->route('calender.index')
            ->with('success', 'Jadwal rutin berhasil ditambahkan.');
    }

    /**
     * Delete the authenticated user's recurring schedule.
     */
    public function destroy(Request $request, RecurringSchedule $recurringSchedule): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($recurringSchedule->user_id === $user->id, 404);

        $recurringSchedule->delete();

        return redirect()
            ->route('calender.index')
            ->with('success', 'Jadwal rutin berhasil dihapus.');
    }
}
