<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'meal_id',
        'member_id',
        'breakfast',
        'lunch',
        'dinner',
        'guest_breakfast',
        'guest_lunch',
        'guest_dinner',
    ];

    protected $casts = [
        'breakfast' => 'float',
        'lunch' => 'float',
        'dinner' => 'float',
        'guest_breakfast' => 'float',
        'guest_lunch' => 'float',
        'guest_dinner' => 'float',
    ];

    public function meal(): BelongsTo
    {
        return $this->belongsTo(Meal::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
