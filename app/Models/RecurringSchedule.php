<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'day_of_week', 'start_time', 'end_time'])]
class RecurringSchedule extends Model
{
    /**
     * The user who owns this recurring schedule.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The category this recurring schedule belongs to.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Check whether this schedule occurs on the given date.
     *
     * day_of_week follows ISO-8601: 1 = Senin ... 7 = Minggu, which matches
     * Carbon's dayOfWeekIso. Legacy text values are still accepted.
     */
    public function occursOn(Carbon $date): bool
    {
        if (is_numeric($this->day_of_week)) {
            return (int) $this->day_of_week === $date->dayOfWeekIso;
        }

        return strtolower((string) $this->day_of_week) === strtolower($date->format('l'));
    }
}
