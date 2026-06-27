<?php

namespace App\Models;

use App\Enums\Category;
use App\Enums\ServiceStatus;
use App\Enums\VerificationStatus;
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
 * @property float $location_lat
 * @property float $location_lng
 * @property string|null $contact_phone
 * @property ServiceStatus $availability_status
 * @property VerificationStatus $verification_status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read User $user
 */
class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'location_lat',
        'location_lng',
        'contact_phone',
        'availability_status',
        'verification_status',
    ];

    protected function casts(): array
    {
        return [
            'category' => Category::class,
            'location_lat' => 'float',
            'location_lng' => 'float',
            'availability_status' => ServiceStatus::class,
            'verification_status' => VerificationStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(ServiceRating::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }

    public function scopeActive($query)
    {
        return $query->where('availability_status', ServiceStatus::Active);
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', VerificationStatus::Verified);
    }

    public function scopeInCategory($query, Category $category)
    {
        return $query->where('category', $category);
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
