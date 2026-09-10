<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $fillable = [
        'ticket_number',
        'citizen_name',
        'citizen_phone',
        'description',
        'masked_description',
        'category_id',
        'department_id',
        'location',
        'latitude',
        'longitude',
        'ai_summary',
        'ai_recommendation',
        'ai_confidence',
        'ai_reason',
        'risk_level',
        'is_emergency',
        'needs_clarification',
        'clarification_question',
        'priority',
        'status',
        'privacy_level',
        'resolved_at',
        'closed_at',
        'resolution_note',
        'resolution_image',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'ai_confidence' => 'float',
        'is_emergency' => 'boolean',
        'needs_clarification' => 'boolean',
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ComplaintCategory::class, 'category_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(AgentAction::class);
    }
}
