<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    // Change the name and the phone
    public function update(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
        ]);

        $request->user()->update($data);

        return $request->user()->load('providerProfile');
    }

    // Change the password
    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        $request->user()->update(['password' => $data['password']]);

        return response()->json(['message' => 'Your password was changed.']);
    }
}