<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentAction extends Model
{
    protected $fillable = [
        'report_id',
        'agent',
        'action',
        'input',
        'output',
        'status',
        'processing_time_ms',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
