<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// [FIX - Target Belajar]
#[Fillable(['default_sleep_start', 'default_sleep_end', 'weekly_study_target'])]
// [/FIX - Target Belajar]
class UserPreference extends Model
{
    /**
     * The user these preferences belong to.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
