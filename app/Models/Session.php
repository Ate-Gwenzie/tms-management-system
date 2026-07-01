<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Session extends Model
{
    protected $table = 'event_sessions';
    
    // Set the custom primary key column
    protected $primaryKey = 'session_id';

    // Disable standard timestamps since the table doesn't have them
    public $timestamps = false;

    // Use the actual database schema column names
    protected $fillable = [
        'event_id',
        'session_title',
        'start_date',
        'end_date',
        'location',
    ];

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class, 'event_id');
    }
}