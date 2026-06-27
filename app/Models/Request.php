<?php

namespace App\Models;

use App\Enums\Category;
use App\Enums\RequestStatus;
use App\Enums\UrgencyLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $description
 * @property Category $category
 * @property UrgencyLevel $urgency_level
 * @property float $location_lat
 * @property float $location_lng
 * @property RequestStatus $status
 * @property string|null $contact_phone
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read User $user
 */
class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'title',
        'description',
        'category',
        'urgency_level',
        'location_lat',
        'location_lng',
        'status',
        'contact_phone',
    ];

    protected function casts(): array
    {
        return [
            'category' => Category::class,
            'urgency_level' => UrgencyLevel::class,
            'location_lat' => 'float',
            'location_lng' => 'float',
            'status' => RequestStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function volunteers(): HasMany
    {
        return $this->hasMany(RequestVolunteer::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', RequestStatus::Open);
    }

    public function scopeUrgent($query)
    {
        return $query->where('urgency_level', UrgencyLevel::Critical);
    }

    public function scopeInCategory($query, Category $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByUrgency($query)
    {
        return $query->orderByRaw("CASE urgency_level WHEN 'critical' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 END");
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
