<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    // Points directly to the existing table in your database schema
    protected $table = 'events';

    // Set the matching primary key
    protected $primaryKey = 'event_id';

    // DISABLE AUTOMATIC TIMESTAMP TRACKING
    public $timestamps = false; 

    protected $fillable = [
        'title',
        'description',
        'capacity',
        'status',
        'instructor_id',
        'instructor_role_id', // ADDED: Required for foreign key mapping
        'type_id',            // ADDED: Required for foreign key mapping
        'image_path',
    ];

    /**
     * Get the sessions associated with this seminar track.
     */
    public function sessions()
    {
        return $this->hasMany(EventSession::class, 'event_id', 'event_id');
    }

    /**
     * Get the enrolled users.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'enrollments', 'event_id', 'client_id', 'event_id', 'user_id');
    }
}