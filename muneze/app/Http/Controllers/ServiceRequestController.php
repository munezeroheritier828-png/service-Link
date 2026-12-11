<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceRequestController extends Controller
{
    // A customer sends a request to a provider
    public function store(Request $request)
    {
        $data = $request->validate([
            // the provider must exist AND be approved
            'provider_profile_id' => ['required', Rule::exists('provider_profiles', 'id')->where('status', 'approved')],
            'description'         => 'required|string|min:10|max:1000',
            'preferred_date'      => 'nullable|date|after_or_equal:today',
        ]);

        $serviceRequest = ServiceRequest::create([
            'customer_id'         => $request->user()->id,
            'provider_profile_id' => $data['provider_profile_id'],
            'description'         => $data['description'],
            'preferred_date'      => $data['preferred_date'] ?? null,
            'status'              => 'pending',
        ]);

        return response()->json($serviceRequest->present(), 201);
    }

    // The customer cancels his own request
    public function cancel(Request $request, ServiceRequest $serviceRequest)
    {
        abort_unless($serviceRequest->customer_id === $request->user()->id, 403, 'This request is not yours.');
        abort_unless(in_array($serviceRequest->status, ['pending', 'accepted'], true), 422, 'You cannot cancel this request now.');

        $serviceRequest->update(['status' => 'cancelled']);

        return $serviceRequest->present();
    }

    // The provider answers a request
    public function status(Request $request, ServiceRequest $serviceRequest)
    {
        $data = $request->validate([
            'status' => 'required|in:accepted,declined,completed',
        ]);

        abort_unless(
            $serviceRequest->providerProfile->user_id === $request->user()->id,
            403,
            'This request is not for you.'
        );

        // From which status to which status is allowed
        $allowed = [
            'pending'  => ['accepted', 'declined'],
            'accepted' => ['completed'],
        ];

        abort_unless(
            in_array($data['status'], $allowed[$serviceRequest->status] ?? [], true),
            422,
            'You cannot change this request to ' . $data['status'] . '.'
        );

        $serviceRequest->update(['status' => $data['status']]);

        return $serviceRequest->present();
    }
}