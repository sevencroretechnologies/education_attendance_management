<?php

namespace App\Models;

use App\Enums\SessionStatus;
use App\Models\Concerns\BelongsToCampus;
use App\Models\Concerns\TracksAuthor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceSession extends Model
{
    use BelongsToCampus, HasFactory, SoftDeletes, TracksAuthor;

    protected $fillable = [
        'campus_id',
        'faculty_allocation_id',
        'session_date',
        'start_time',
        'end_time',
        'topic',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'status' => SessionStatus::class,
        ];
    }

    public function allocation(): BelongsTo
    {
        return $this->belongsTo(FacultyAllocation::class, 'faculty_allocation_id');
    }

    public function records(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
