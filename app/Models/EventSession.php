<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventSession extends Model
{
    use HasFactory;

    // Explicitly target the physical table name
    protected $table = 'event_sessions';

    // FIXED: Removed $primaryKey override because migration uses default 'id'
    // FIXED: Removed $timestamps = false because migration uses $table->timestamps()

    protected $fillable = [
        'event_id', 
        'session_title', 
        'start_date', 
        'end_date', 
        'location'
    ];

    // Ensures dates are cleanly cast to Carbon instances for formatting/manipulation
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Get the seminar track that owns this specific session.
     */
    public function seminar(): BelongsTo
    {
        // FIXED: Point to Seminar model instead of Event model using 'event_id'
        return $this->belongsTo(Seminar::class, 'event_id', 'id');
    }
}