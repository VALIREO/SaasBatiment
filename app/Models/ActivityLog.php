<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'user_id', 'subject_type', 'subject_id',
        'event', 'description', 'properties', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    // Relations
    public function company() { return $this->belongsTo(Company::class); }
    public function user()    { return $this->belongsTo(User::class); }

    public function subject()
    {
        return $this->morphTo();
    }

    // Helper statique pour créer un log facilement
    public static function log(string $event, $subject = null, array $properties = [], string $description = ''): self
    {
        return static::create([
            'company_id'   => auth()->user()?->current_company_id ?? null,
            'user_id'      => auth()->id(),
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->id,
            'event'        => $event,
            'description'  => $description,
            'properties'   => $properties,
            'ip_address'   => request()->ip(),
            'user_agent'   => request()->userAgent(),
        ]);
    }
}
