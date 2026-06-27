<?php

namespace App\Models;

use App\Enums\ActivityType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property int|null $user_id
 * @property ActivityType $type
 * @property string $entity_type
 * @property int $entity_id
 * @property string $description
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read User|null $user
 */
class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'type',
        'entity_type',
        'entity_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'type' => ActivityType::class,
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeOfType($query, ActivityType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    public function scopeLatest($query, int $limit = 20)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    public static function log(ActivityType $type, Model $entity, ?string $description = null): static
    {
        return static::create([
            'user_id' => $entity->user_id ?? null,
            'type' => $type,
            'entity_type' => class_basename($entity),
            'entity_id' => $entity->getKey(),
            'description' => $description ?? $type->label(),
        ]);
    }
}
