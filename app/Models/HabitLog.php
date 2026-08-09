<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HabitLog extends Model
{

    use HasFactory;

    protected $fillable = [
        'user_id',
        'habit_id',
        'completed_at'
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function habits(): BelongsTo {
        return $this->belongsTo(Habit::class);
    }

}
