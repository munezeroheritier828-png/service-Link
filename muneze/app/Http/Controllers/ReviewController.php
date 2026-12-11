<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // A customer reviews the provider of a completed request
    public function store(Request $request, ServiceRequest $serviceRequest)
    {
        abort_unless($serviceRequest->customer_id === $request->user()->id, 403, 'This request is not yours.');
        abort_unless($serviceRequest->status === 'completed', 422, 'You can review only a completed request.');

        $data = $request->validate([
            'rating'  => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:500',
        ]);

        $alreadyReviewed = Review::where('provider_profile_id', $serviceRequest->provider_profile_id)
            ->where('customer_id', $request->user()->id)
            ->exists();

        abort_if($alreadyReviewed, 422, 'You already reviewed this provider.');

        Review::create([
            'provider_profile_id' => $serviceRequest->provider_profile_id,
            'customer_id'         => $request->user()->id,
            'rating'              => $data['rating'],
            'comment'             => $data['comment'] ?? null,
        ]);

        return response()->json(['message' => 'Thank you for your review.'], 201);
    }
}