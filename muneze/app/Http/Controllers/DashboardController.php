<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ProviderProfile;
use App\Models\Review;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function customer(Request $request)
    {
        $requests = ServiceRequest::withDetails()
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->get();

        $reviewed = Review::where('customer_id', $request->user()->id)
            ->pluck('provider_profile_id')
            ->all();

        return [
            'stats' => [
                'total'     => $requests->count(),
                'pending'   => $requests->where('status', 'pending')->count(),
                'accepted'  => $requests->where('status', 'accepted')->count(),
                'completed' => $requests->where('status', 'completed')->count(),
            ],
            'requests' => $requests->map(fn ($r) => $r->present() + [
                'reviewed' => in_array($r->provider_profile_id, $reviewed),
            ])->values(),
        ];
    }

    public function provider(Request $request)
    {
        $profile = $request->user()->providerProfile;

        if (! $profile) {
            return response()->json(['message' => 'You have no provider profile.'], 404);
        }

        $requests = ServiceRequest::withDetails()
            ->where('provider_profile_id', $profile->id)
            ->latest()
            ->get();

        $rating = $profile->reviews()->avg('rating');

        return [
            'profile' => [
                'id'          => $profile->id,
                'status'      => $profile->status,
                'title'       => $profile->title,
                'location'    => $profile->location,
                'bio'         => $profile->bio,
                'category_id' => $profile->category_id,
                'category'    => $profile->category->name,
                'price'       => (float) $profile->price_from,
                'unit'        => $profile->price_unit,
            ],
            'stats' => [
                'new'       => $requests->where('status', 'pending')->count(),
                'accepted'  => $requests->where('status', 'accepted')->count(),
                'completed' => $requests->where('status', 'completed')->count(),
                'declined'  => $requests->where('status', 'declined')->count(),
                'rating'    => $rating ? round($rating, 1) : null,
                'reviews'   => $profile->reviews()->count(),
            ],
            'reviews' => $profile->reviews()
                ->with('customer:id,name')
                ->latest()
                ->take(5)
                ->get()
                ->map(fn ($r) => [
                    'id'      => $r->id,
                    'name'    => $r->customer->name,
                    'rating'  => $r->rating,
                    'comment' => $r->comment,
                    'when'    => $r->created_at->diffForHumans(),
                ])
                ->values(),
            'requests' => $requests->map->present()->values(),
        ];
    }

    public function admin()
    {
        $weekAgo   = now()->subDays(7);
        $total     = ServiceRequest::count();
        $completed = ServiceRequest::where('status', 'completed')->count();

        return [
            'stats' => [
                'customers'         => User::where('role', 'customer')->count(),
                'providers'         => ProviderProfile::where('status', 'approved')->count(),
                'open_requests'     => ServiceRequest::whereIn('status', ['pending', 'accepted'])->count(),
                'pending_approvals' => ProviderProfile::where('status', 'pending')->count(),
                'new_customers'     => User::where('role', 'customer')->where('created_at', '>=', $weekAgo)->count(),
                'new_providers'     => ProviderProfile::where('created_at', '>=', $weekAgo)->count(),
                'requests_total'    => $total,
                'completion_rate'   => $total ? round($completed / $total * 100) : 0,
            ],

            'status_counts' => ServiceRequest::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),

            'categories' => Category::withCount([
                    'providerProfiles as total' => fn ($q) => $q->where('status', 'approved'),
                ])
                ->orderByDesc('total')
                ->take(6)
                ->get()
                ->map(fn ($c) => ['name' => $c->name, 'total' => $c->total])
                ->values(),

            'top_providers' => ProviderProfile::where('status', 'approved')
                ->with(['user:id,name', 'category:id,name'])
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->orderByDesc('reviews_avg_rating')
                ->take(5)
                ->get()
                ->map(fn ($p) => [
                    'id'      => $p->id,
                    'name'    => $p->user->name,
                    'title'   => $p->title,
                    'rating'  => $p->reviews_avg_rating ? round($p->reviews_avg_rating, 1) : null,
                    'reviews' => $p->reviews_count,
                ])
                ->values(),

            'requests' => ServiceRequest::withDetails()->latest()->take(8)->get()->map->present()->values(),

            'approvals' => ProviderProfile::where('status', 'pending')
                ->with(['user:id,name', 'category:id,name'])
                ->latest()
                ->get()
                ->map(fn ($p) => [
                    'id'      => $p->id,
                    'name'    => $p->user->name,
                    'job'     => $p->title . ' · ' . $p->category->name,
                    'applied' => $p->created_at->diffForHumans(),
                ])
                ->values(),
        ];
    }

    public function setProviderStatus(Request $request, ProviderProfile $providerProfile)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected,pending',
        ]);

        $providerProfile->update($data);

        return ['id' => $providerProfile->id, 'status' => $providerProfile->status];
    }
}