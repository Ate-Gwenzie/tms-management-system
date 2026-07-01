<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $table = 'materials';
    protected $primaryKey = 'material_id';

    protected $fillable = [
        'event_id',
        'title',
        'file_path',
        'description'
    ];

    /**
     * Get the training event that owns this material asset.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }
}