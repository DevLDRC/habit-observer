<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'user_id',
    ];

    public function habitLogs(): HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wasCompletedOn(string $date): bool
    {
        return $this->habitLogs
            ->where('user_id', Auth::user()->id)
            ->where('completed_at', $date)
            ->isNotEmpty();
    }

    public function wasCompletedToday(): bool
    {
        return $this->wasCompletedOn(Carbon::today()->toDateString());
    }
}
