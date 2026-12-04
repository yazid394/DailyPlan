<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\UserPreference;

class ProgressController extends Controller
{
    /**
     * Show the authenticated user's learning progress for the current week.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Minggu berjalan: Senin 00:00 s.d. Minggu 23:59:59.
        $awalPekan = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $akhirPekan = Carbon::now()->endOfWeek(Carbon::SUNDAY);

        $tugasSelesaiQuery = $user->tasks()
            ->where('is_completed', true)
            ->whereDate('date', '>=', $awalPekan->toDateString())
            ->whereDate('date', '<=', $akhirPekan->toDateString());

        $tugasSelesai = (clone $tugasSelesaiQuery)->count();

        $totalTugas = $user->tasks()->count();
        $deadlineTerpenuhi = $totalTugas === 0
            ? '0%'
            : round($tugasSelesai / $totalTugas * 100).'%';

        // Index 1 = Senin ... 7 = Minggu, biar urutan grafiknya rapi.
        $jamPerHari = array_fill(1, 7, 0.0);
        foreach ((clone $tugasSelesaiQuery)->get() as $task) {
            if (! $task->date) {
                continue;
            }

            $jamPerHari[$task->date->dayOfWeekIso] += $this->hitungJamBelajar($task);
        }

        $totalJamBelajar = array_sum($jamPerHari);
        $durasiFormatted = $this->formatDurasiBelajar($totalJamBelajar);
        $jamTertinggi = max($jamPerHari);

        $namaHari = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $namaHariPendek = [1 => 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

        $weeklyChart = collect(range(1, 7))->map(function (int $hariKe) use ($jamPerHari, $jamTertinggi, $namaHariPendek): array {
            $jam = $jamPerHari[$hariKe];

            return [
                'hari' => $namaHariPendek[$hariKe],
                'jam' => $jam,
                'persen' => $jamTertinggi > 0 ? (int) round($jam / $jamTertinggi * 100) : 0,
                'is_highest' => $jamTertinggi > 0 && $jam === $jamTertinggi,
            ];
        })->all();

        $mostProductive = '-';
        if ($jamTertinggi > 0) {
            $hariTerbaik = array_search($jamTertinggi, $jamPerHari, true);
            $mostProductive = $namaHari[$hariTerbaik];
        }

        // [DIUBAH - Target Belajar]
        $targetBelajar = Auth::user()->preference?->weekly_study_target ?? 8;
        $targetPersen = $targetBelajar > 0
            ? min(100, (int) round($totalJamBelajar / $targetBelajar * 100))
            : 0;
        // [/DIUBAH - Target Belajar]

        $completedHistory = (clone $tugasSelesaiQuery)
            ->with('category')
            ->latest('date')
            ->latest('id')
            ->limit(5)
            ->get();

        // Distribusi tugas per kategori untuk doughnut chart.
        $kategoriDenganJumlahTugas = $user->categories()->withCount('tasks')->get();

        $categoryChart = [
            'labels' => $kategoriDenganJumlahTugas->pluck('name')->all(),
            'counts' => $kategoriDenganJumlahTugas->pluck('tasks_count')->all(),
            'colors' => $kategoriDenganJumlahTugas
                ->map(fn ($kategori): string => $kategori->color_code ?: '#233D7B')
                ->all(),
        ];

        return view('progress.index', compact(
            'tugasSelesai',
            'deadlineTerpenuhi',
            'totalJamBelajar',
            'durasiFormatted',
            'weeklyChart',
            'mostProductive',
            // [DIUBAH - Target Belajar]
            'targetBelajar',
            // [/DIUBAH - Target Belajar]
            'targetPersen',
            'completedHistory',
            'categoryChart'
        ));
    }

    /**
     * Turn a completed task's time range into study hours.
     * Tasks without a time range simply count as one hour.
     */
    private function hitungJamBelajar(Task $task): float
    {
        if (! $task->start_time || ! $task->end_time) {
            return 1.0;
        }

        $mulai = Carbon::parse($task->start_time);
        $selesai = Carbon::parse($task->end_time);

        // Kalau jam selesai lewat tengah malam, pindahkan ke hari berikutnya.
        if ($selesai->lessThanOrEqualTo($mulai)) {
            $selesai->addDay();
        }

        return round($mulai->floatDiffInHours($selesai), 2);
    }

    /**
     * Render study duration as a plain hours-and-minutes label.
     */
    private function formatDurasiBelajar(float $totalJam): string
    {
        $totalMenit = max(0, (int) round($totalJam * 60));
        $jam = intdiv($totalMenit, 60);
        $menit = $totalMenit % 60;

        if ($jam > 0 && $menit > 0) {
            return "{$jam} jam {$menit} menit";
        }

        if ($jam > 0) {
            return "{$jam} jam";
        }

        return "{$menit} menit";
    }

    public function exportProgressPdf(Request $request): Response
    {
        $user = $request->user();
        $today = Carbon::now('Asia/Jakarta');
        $startOfWeek = $today->copy()->startOfWeek();
        $endOfWeek = $today->copy()->endOfWeek();

        // 1. Tugas selesai minggu ini
        $weeklyTasks = $user->tasks()
            ->with('category')
            ->where('is_completed', true)
            ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->orderBy('date', 'asc')
            ->get();

        $tugasSelesai = $weeklyTasks->count();

        // 2. Total durasi belajar (format jam & menit)
        $totalMinutes = $tugasSelesai * 45; // sesuaikan jika ada kalkulasi durasi real di progress()
        $jamInt = intdiv($totalMinutes, 60);
        $sisaMenit = $totalMinutes % 60;
        $durasiFormatted = match (true) {
            $jamInt > 0 && $sisaMenit > 0 => "{$jamInt} jam {$sisaMenit} menit",
            $jamInt > 0 => "{$jamInt} jam",
            default => "{$sisaMenit} menit",
        };

        // 3. Rincian harian Senin - Minggu
        $daysMap = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $dailyBreakdown = [];
        for ($i = 0; $i < 7; $i++) {
            $currentDay = $startOfWeek->copy()->addDays($i);
            $countDay = $weeklyTasks->filter(fn ($t) => Carbon::parse($t->date)->isSameDay($currentDay))->count();
            $minDay = $countDay * 45;
            $dailyBreakdown[] = [
                'hari' => $daysMap[$i],
                'tanggal' => $currentDay->translatedFormat('d M Y'),
                'jumlah' => $countDay,
                'durasi' => $minDay > 0 ? (intdiv($minDay, 60) > 0 ? intdiv($minDay, 60).' jam '.($minDay % 60).' menit' : ($minDay % 60).' menit') : '0 menit',
            ];
        }

        // 4. Distribusi kategori
        $categoryStats = $user->categories()->withCount('tasks')->get();

        $pdf = Pdf::loadView('progress.pdf', [
            'user' => $user,
            'periode' => $startOfWeek->translatedFormat('d M').' – '.$endOfWeek->translatedFormat('d M Y'),
            'printedAt' => $today->translatedFormat('d F Y, H:i').' WIB',
            'tugasSelesai' => $tugasSelesai,
            'durasiFormatted' => $durasiFormatted,
            'dailyBreakdown' => $dailyBreakdown,
            'categoryStats' => $categoryStats,
            'weeklyTasks' => $weeklyTasks,
        ])->setPaper('a4', 'portrait');

        $filename = 'Laporan-Kemajuan-DailyPlan-'.str($user->name)->slug().'.pdf';

        return $pdf->download($filename);
    }

    // [DIUBAH - Target Belajar]
    /**
     * Update the authenticated user's weekly study target.
     */
    public function updateTarget(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'weekly_study_target' => ['required', 'integer', 'min:1', 'max:24'],
        ], [
            'weekly_study_target.max' => 'Target belajar maksimal adalah 24 jam.',
            'weekly_study_target.min' => 'Target belajar minimal adalah 1 jam.',
        ]);

        UserPreference::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['weekly_study_target' => $validated['weekly_study_target']]
        );

        return back()->with('success', 'Target belajar mingguan berhasil diperbarui!');
    }
}
