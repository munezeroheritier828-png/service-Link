<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ProviderProfile;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. The admin
        User::updateOrCreate(
            ['email' => 'admin@servicelink.test'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        // 2. The 12 categories
        $names = [
            'Home repair', 'Automotive', 'Tech & IT', 'Cleaning',
            'Personal care', 'Education', 'Delivery', 'Business',
            'Events', 'Agriculture', 'Property', 'Other',
        ];
        foreach ($names as $name) {
            Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        // 3. Three sample customers (they write the reviews)
        $customers = [];
        foreach ([['Sam R.', 'sam@example.com'], ['Lea T.', 'lea@example.com'], ['Omar B.', 'omar@example.com']] as [$n, $e]) {
            $customers[] = User::updateOrCreate(
                ['email' => $e],
                ['name' => $n, 'password' => Hash::make('password'), 'role' => 'customer']
            );
        }

        // 4. Six approved sample providers
        $providers = [
            ['Alice Brown', 'alice@example.com', 'Plumber', 'Home repair', 'City center', 12, 'hour',
                'I fix leaks, install pipes and repair bathrooms. I have 8 years of experience and I bring my own tools.', [5, 4, 5]],
            ['John Kamau', 'john@example.com', 'Mechanic', 'Automotive', 'North district', 15, 'hour',
                'I repair cars and motorbikes. I can come to your place for small jobs.', [4, 4, 5]],
            ['Grace Noel', 'grace@example.com', 'IT support', 'Tech & IT', 'City center', 10, 'hour',
                'I help with computers, phones, Wi-Fi and small office networks.', [5, 5, 5]],
            ['Eric Hall', 'eric@example.com', 'House cleaner', 'Cleaning', 'South district', 8, 'hour',
                'I clean homes, offices and shops. I use safe products.', [3, 4, 4]],
            ['Diane Ivy', 'diane@example.com', 'Tutor', 'Education', 'East district', 9, 'hour',
                'I teach math and science to primary and secondary students.', [5, 4, 4]],
            ['Paul Nash', 'paul@example.com', 'Courier', 'Delivery', 'City center', 5, 'trip',
                'I deliver packages and food quickly inside the city.', [4, 5, 3]],
        ];
        $comments = [
            'Fast and clean work. Everything was done in one hour.',
            'Very polite, and the price was fair.',
            'Good job. He came a little late.',
        ];

        foreach ($providers as [$name, $email, $title, $category, $location, $price, $unit, $bio, $ratings]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password'), 'role' => 'provider']
            );

            $profile = ProviderProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'category_id' => Category::where('name', $category)->first()->id,
                    'title'       => $title,
                    'location'    => $location,
                    'bio'         => $bio,
                    'price_from'  => $price,
                    'price_unit'  => $unit,
                    'status'      => 'approved',
                ]
            );

            if ($profile->reviews()->count() === 0) {
                foreach ($customers as $i => $customer) {
                    Review::create([
                        'provider_profile_id' => $profile->id,
                        'customer_id'         => $customer->id,
                        'rating'              => $ratings[$i],
                        'comment'             => $comments[$i],
                    ]);
                }
            }
        }
    }
}