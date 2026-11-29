<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecurringScheduleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contohJadwal = [
            [
                'title' => 'Belajar Pemrograman Web',
                'day_of_week' => 1,
                'start_time' => '19:00:00',
                'end_time' => '20:30:00',
            ],
            [
                'title' => 'Latihan Rutin Pramuka',
                'day_of_week' => 3,
                'start_time' => '15:30:00',
                'end_time' => '17:00:00',
            ],
            [
                'title' => 'Review Materi & Tugas',
                'day_of_week' => 5,
                'start_time' => '20:00:00',
                'end_time' => '21:00:00',
            ],
            [
                'title' => 'Olahraga Pagi',
                'day_of_week' => 6,
                'start_time' => '06:30:00',
                'end_time' => '07:15:00',
            ],
        ];

        User::query()
            ->orderBy('id')
            ->each(function (User $user) use ($contohJadwal): void {
                foreach ($contohJadwal as $jadwal) {
                    // firstOrCreate makes the seeder safe to run more than once.
                    $user->recurringSchedules()->firstOrCreate(
                        [
                            'title' => $jadwal['title'],
                            'day_of_week' => $jadwal['day_of_week'],
                        ],
                        [
                            'start_time' => $jadwal['start_time'],
                            'end_time' => $jadwal['end_time'],
                        ]
                    );
                }
            });
    }
}
