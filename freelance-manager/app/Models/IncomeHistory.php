<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomeHistory extends Model
{
    protected $table = 'income_history';
    
    protected $fillable = [
        'user_id',
        'employer',
        'task_description',
        'pages',
        'rate',
        'amount',
        'task_date',
        'paid_at',
        'notes'
    ];

    protected $casts = [
        'task_date' => 'date',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
        'rate' => 'decimal:2',
        'pages' => 'integer'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
