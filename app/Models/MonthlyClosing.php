<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonthlyClosing extends Model
{
    use HasFactory;

    protected $fillable = [
        'mess_id',
        'month',
        'total_meals',
        'total_expenses',
        'meal_rate',
        'closed_by',
        'status',
    ];

    protected $casts = [
        'total_meals' => 'float',
        'total_expenses' => 'float',
        'meal_rate' => 'float',
    ];

    public function mess(): BelongsTo
    {
        return $this->belongsTo(Mess::class);
    }

    public function closedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function dues(): HasMany
    {
        return $this->hasMany(Due::class);
    }
}
