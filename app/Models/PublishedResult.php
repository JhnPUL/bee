<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublishedResult extends Model
{
    use HasFactory;

    protected $primaryKey = 'result_id';

    protected $fillable = [
        'event_id',
        'publish_date',
        'published_by',
        'result_status',
        'result_summary',
        'winner_candidate_id',
        'results_file_path',
        'results_hash',
    ];

    protected $casts = [
        'publish_date' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Candidate::class, 'winner_candidate_id');
    }
}
