<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ProviderProfile;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        // Two providers who wait for the admin approval
        $waiting = [
            ['Mark Tano', 'mark@example.com', 'Electrician', 'Home repair', 'North district', 14],
            ['Rita Sun', 'rita@example.com', 'Hair stylist', 'Personal care', 'East district', 7],
        ];

        foreach ($waiting as [$name, $email, $title, $category, $location, $price]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password'), 'role' => 'provider']
            );

            ProviderProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'category_id' => Category::where('name', $category)->first()->id,
                    'title'       => $title,
                    'location'    => $location,
                    'price_from'  => $price,
                    'price_unit'  => 'hour',
                    'status'      => 'pending',
                ]
            );
        }

        // Sample requests (only if the table is empty)
        if (ServiceRequest::count() > 0) {
            return;
        }

        $rows = [
            ['sam@example.com',  'alice@example.com', 'Fix a leak in the kitchen',                  'pending',   3],
            ['sam@example.com',  'john@example.com',  'Change the oil of my car',                   'accepted',  5],
            ['sam@example.com',  'grace@example.com', 'Set up the Wi-Fi at home',                   'completed', null],
            ['sam@example.com',  'eric@example.com',  'Clean three rooms in my house',              'declined',  null],
            ['lea@example.com',  'alice@example.com', 'Install a new sink in the bathroom',         'pending',   4],
            ['omar@example.com', 'alice@example.com', 'Replace two old pipes under the house',      'accepted',  6],
        ];

        foreach ($rows as [$customerEmail, $providerEmail, $text, $status, $days]) {
            $customer = User::where('email', $customerEmail)->first();
            $profile = ProviderProfile::whereHas('user', fn ($q) => $q->where('email', $providerEmail))->first();

            if (! $customer || ! $profile) {
                continue;
            }

            ServiceRequest::create([
                'customer_id'         => $customer->id,
                'provider_profile_id' => $profile->id,
                'description'         => $text,
                'preferred_date'      => $days ? now()->addDays($days)->toDateString() : null,
                'status'              => $status,
            ]);
        }
    }
}