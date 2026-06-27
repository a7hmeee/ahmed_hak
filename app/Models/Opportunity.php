<?php

namespace App\Models;

use App\Enums\OpportunityStatus;
use App\Enums\OpportunityType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $description
 * @property OpportunityType $type
 * @property string|null $location_text
 * @property float|null $location_lat
 * @property float|null $location_lng
 * @property string|null $requirements
 * @property \Illuminate\Support\Carbon|null $expiry_date
 * @property OpportunityStatus $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read User $user
 */
class Opportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'type',
        'location_text',
        'location_lat',
        'location_lng',
        'requirements',
        'expiry_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => OpportunityType::class,
            'location_lat' => 'float',
            'location_lng' => 'float',
            'expiry_date' => 'date',
            'status' => OpportunityStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(OpportunityApplication::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', OpportunityStatus::Active);
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expiry_date')
              ->orWhere('expiry_date', '>=', now());
        });
    }

    public function scopeByType($query, OpportunityType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeNearby($query, float $lat, float $lng, float $radiusKm = 10)
    {
        $haversine = "(6371 * acos(cos(radians(?)) * cos(radians(location_lat)) * cos(radians(location_lng) - radians(?)) + sin(radians(?)) * sin(radians(location_lat))))";

        return $query
            ->selectRaw("*, {$haversine} AS distance", [$lat, $lng, $lat])
            ->having('distance', '<', $radiusKm)
            ->orderBy('distance');
    }
}
