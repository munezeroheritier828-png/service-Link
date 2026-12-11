<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProviderProfileController extends Controller
{
    public function update(Request $request)
    {
        $profile = $request->user()->providerProfile;

        abort_unless($profile, 404, 'You have no provider profile.');

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'bio'         => 'nullable|string|max:1000',
            'price_from'  => 'required|numeric|min:0|max:1000000',
            'price_unit'  => 'required|in:hour,day,job,trip',
        ]);

        $profile->update($data);

        return ['message' => 'Your profile was saved.'];
    }
}