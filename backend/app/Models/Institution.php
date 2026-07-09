<?php

namespace App\Models;

use App\Enums\Role;
use App\Models\Concerns\TracksAuthor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institution extends Model
{
    use HasFactory, SoftDeletes, TracksAuthor;

    protected $fillable = [
        'institution_type_id',
        'name',
        'code',
        'email',
        'phone',
        'address',
        'logo_path',
        'status',
    ];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(InstitutionType::class, 'institution_type_id');
    }

    public function campuses(): HasMany
    {
        return $this->hasMany(Campus::class);
    }

    public function admins(): HasMany
    {
        return $this->hasMany(User::class)->where('role', Role::InstitutionAdmin->value);
    }
}
