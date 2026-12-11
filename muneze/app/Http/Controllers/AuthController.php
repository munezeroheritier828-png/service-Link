<?php

namespace App\Http\Controllers;

use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Create a new account (customer or provider)
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:users,email',
            'phone'       => 'nullable|string|max:30',
            'password'    => 'required|string|min:8|confirmed',
            'role'        => 'required|in:customer,provider',
            'category_id' => 'required_if:role,provider|nullable|exists:categories,id',
            'title'       => 'required_if:role,provider|nullable|string|max:255',
            'location'    => 'required_if:role,provider|nullable|string|max:255',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'phone'    => $data['phone'] ?? null,
                'password' => $data['password'],
                'role'     => $data['role'],
            ]);

            if ($data['role'] === 'provider') {
                ProviderProfile::create([
                    'user_id'     => $user->id,
                    'category_id' => $data['category_id'],
                    'title'       => $data['title'],
                    'location'    => $data['location'],
                    'status'      => 'pending',
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json($user->load('providerProfile'), 201);
    }

    // Check the email and the password, then start the session
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'The email or the password is wrong.',
            ]);
        }

        $request->session()->regenerate();

        return $request->user()->load('providerProfile');
    }

    // End the session
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }

    // Who is logged in now? (null if nobody)
    public function me(Request $request)
    {
        return response()->json($request->user()?->load('providerProfile'));
    }
}