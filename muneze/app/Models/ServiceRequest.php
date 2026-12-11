<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $fillable = [
        'customer_id', 'provider_profile_id',
        'description', 'preferred_date', 'status',
    ];

    protected function casts(): array
    {
        return ['preferred_date' => 'date'];
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function providerProfile()
    {
        return $this->belongsTo(ProviderProfile::class);
    }

    // Load everything present() needs in 3 queries, not 3 queries for each row
    public function scopeWithDetails($query)
    {
        return $query->with([
            'customer:id,name',
            'providerProfile.user:id,name',
            'providerProfile.category:id,name',
        ]);
    }

    // The data we send to Vue
    public function present(): array
    {
        $this->loadMissing([
            'customer:id,name',
            'providerProfile.user:id,name',
            'providerProfile.category:id,name',
        ]);

        $profile = $this->providerProfile;

        return [
            'id'             => $this->id,
            'description'    => $this->description,
            'preferred_date' => $this->preferred_date?->format('d M Y'),
            'status'         => $this->status,
            'created'        => $this->created_at->diffForHumans(),
            'customer'       => $this->customer->name,
            'provider'       => $profile->user->name,
            'provider_id'    => $profile->id,
            'service'        => $profile->title . ' · ' . $profile->category->name,
        ];
    }
}