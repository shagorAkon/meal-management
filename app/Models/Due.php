<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Due extends Model
{
    use HasFactory;

    protected $fillable = [
        'monthly_closing_id',
        'member_id',
        'total_meals',
        'total_cost',
        'total_deposit',
        'total_bazaar_paid',
        'balance',
    ];

    protected $casts = [
        'total_meals' => 'float',
        'total_cost' => 'float',
        'total_deposit' => 'float',
        'total_bazaar_paid' => 'float',
        'balance' => 'float',
    ];

    public function monthlyClosing(): BelongsTo
    {
        return $this->belongsTo(MonthlyClosing::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
