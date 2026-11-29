<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RecurringScheduleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecurringScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_recurring_schedule_routes_require_authentication(): void
    {
        $this->post(route('recurring-schedules.store'), [])->assertRedirect(route('login'));
        $this->delete(route('recurring-schedules.destroy', 1))->assertRedirect(route('login'));
    }

    public function test_user_can_add_a_weekly_recurring_schedule(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('recurring-schedules.store'), [
                'title' => 'Belajar Pemrograman Web',
                'day_of_week' => 1,
                'start_time' => '19:00',
                'end_time' => '20:30',
            ])
            ->assertRedirect(route('calender.index'))
            ->assertSessionHas('success');

        $schedule = $user->recurringSchedules()->sole();

        $this->assertSame('Belajar Pemrograman Web', $schedule->title);
        $this->assertSame(1, (int) $schedule->day_of_week);
        $this->assertSame('19:00', substr((string) $schedule->start_time, 0, 5));
        $this->assertSame('20:30', substr((string) $schedule->end_time, 0, 5));
    }

    public function test_store_rejects_an_invalid_day_of_week(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('recurring-schedules.store'), [
                'title' => 'Jadwal Salah',
                'day_of_week' => 8,
                'start_time' => '08:00',
                'end_time' => '09:00',
            ])
            ->assertSessionHasErrors('day_of_week');

        $this->assertSame(0, $user->recurringSchedules()->count());
    }

    public function test_user_can_delete_only_their_own_recurring_schedule(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $jadwal = $user->recurringSchedules()->create([
            'title' => 'Jadwal Saya',
            'day_of_week' => 2,
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        $jadwalOrangLain = $otherUser->recurringSchedules()->create([
            'title' => 'Jadwal Orang Lain',
            'day_of_week' => 4,
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($otherUser)
            ->delete(route('recurring-schedules.destroy', $jadwal))
            ->assertNotFound();

        $this->assertDatabaseHas('recurring_schedules', ['id' => $jadwal->id]);

        $this->actingAs($user)
            ->delete(route('recurring-schedules.destroy', $jadwal))
            ->assertRedirect(route('calender.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('recurring_schedules', ['id' => $jadwal->id]);
        $this->assertDatabaseHas('recurring_schedules', ['id' => $jadwalOrangLain->id]);
    }

    public function test_seeder_creates_four_examples_per_user(): void
    {
        $user = User::factory()->create();

        $this->seed(RecurringScheduleSeeder::class);

        $this->assertSame(4, $user->recurringSchedules()->count());
        $this->assertDatabaseHas('recurring_schedules', [
            'user_id' => $user->id,
            'title' => 'Belajar Pemrograman Web',
            'day_of_week' => 1,
        ]);
    }
}
