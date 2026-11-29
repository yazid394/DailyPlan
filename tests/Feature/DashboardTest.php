<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_real_tasks_recurrings_and_deadlines(): void
    {
        $user = User::factory()->create(['name' => 'Yazid Diansyah']);
        $today = today();
        $besok = today()->addDay();

        $user->tasks()->create([
            'title' => 'Tugas Hari Ini',
            'date' => $today->toDateString(),
            'start_time' => '09:00:00',
            'priority' => 'HIGH',
        ]);

        $user->tasks()->create([
            'title' => 'Tugas Selesai Hari Ini',
            'date' => $today->toDateString(),
            'start_time' => '10:00:00',
            'priority' => 'LOW',
            'is_completed' => true,
        ]);

        $user->tasks()->create([
            'title' => 'Deadline Besok',
            'date' => $besok->toDateString(),
            'priority' => 'MEDIUM',
        ]);

        $user->recurringSchedules()->create([
            'title' => 'Senam Pagi',
            'day_of_week' => $today->dayOfWeekIso,
            'start_time' => '07:00:00',
            'end_time' => '08:00:00',
        ]);

        $pemilikLain = User::factory()->create();
        $pemilikLain->tasks()->create([
            'title' => 'Tugas Rahasia Orang Lain',
            'date' => $today->toDateString(),
            'priority' => 'HIGH',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Yazid')
            ->assertSee('Tugas Hari Ini')
            ->assertSee('Tugas Selesai Hari Ini')
            ->assertSee('Senam Pagi')
            ->assertSee('Deadline Besok')
            ->assertSee('50%')
            ->assertDontSee('Tugas Rahasia Orang Lain');
    }

    public function test_dashboard_todo_menu_has_real_quick_actions_for_each_task(): void
    {
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'title' => 'Tugas Dengan Menu',
            'date' => today()->toDateString(),
            'priority' => 'MEDIUM',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('toggleTodoMenu(event, '.$task->id.')', false)
            ->assertSee('todo-dropdown-'.$task->id)
            ->assertSee(route('task.edit', $task), false)
            ->assertSee(route('task.index'), false)
            ->assertSee(route('task.destroy', $task), false)
            ->assertSee('Edit Tugas')
            ->assertSee('Lihat Detail / Pantau Tugas')
            ->assertSee('Yakin ingin menghapus tugas ini?', false);
    }

    public function test_dashboard_uses_iso_day_of_week_including_sunday(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 29, 12, 0, 0)); // Minggu = ISO 7.

        $user = User::factory()->create();

        $user->recurringSchedules()->create([
            'title' => 'Ibadah Minggu',
            'day_of_week' => 7,
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]);

        $user->recurringSchedules()->create([
            'title' => 'Jadwal Senin',
            'day_of_week' => 1,
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        // Nilai 0 (dayOfWeek non-ISO) tidak boleh dibaca sebagai Minggu.
        $user->recurringSchedules()->create([
            'title' => 'Jadwal Nol',
            'day_of_week' => 0,
            'start_time' => '11:00',
            'end_time' => '12:00',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Jadwal Rutin Hari Ini')
            ->assertSee('Ibadah Minggu')
            ->assertSee('07:00')
            ->assertSee('08:00')
            ->assertSee(route('calender.index'), false)
            ->assertDontSee('Jadwal Senin')
            ->assertDontSee('Jadwal Nol');
    }

    public function test_dashboard_shows_friendly_empty_state_with_calendar_link(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Belum ada jadwal rutin untuk hari ini.')
            ->assertSee('Tambah jadwal rutin di Kalender')
            ->assertSee(route('calender.index'), false);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }
}
