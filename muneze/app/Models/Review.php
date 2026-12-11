<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['provider_profile_id', 'customer_id', 'rating', 'comment'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function providerProfile()
    {
        return $this->belongsTo(ProviderProfile::class);
    }
}