<?php

namespace App\Http\Controllers;

use App\Models\ProviderProfile;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    // The list, with search and filters
    public function index(Request $request)
    {
        $query = $this->approved();

        if ($q = $request->query('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"))
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"));
            });
        }

        if ($category = $request->query('category')) {
            $query->whereHas('category', fn ($c) => $c->where('name', $category));
        }

        if ($location = $request->query('location')) {
            $query->where('location', 'like', "%{$location}%");
        }

        if ($request->query('sort') === 'price') {
            $query->orderBy('price_from');
        } else {
            $query->orderByDesc('reviews_avg_rating');
        }

        return $query->get()->map(fn ($p) => $this->format($p))->values();
    }

    // One provider, with the reviews
    public function show(Request $request, $id)
    {
        $profile = $this->approved()->findOrFail($id);
        $data = $this->format($profile);

        // The contact is private: only for logged-in users
        if ($request->user()) {
            $data['phone'] = $profile->user->phone;
            $data['email'] = $profile->user->email;
        }

        $data['review_list'] = $profile->reviews()
            ->with('customer:id,name')
            ->latest()
            ->get()
            ->map(fn ($r) => [
                'id'      => $r->id,
                'name'    => $r->customer->name,
                'score'   => $r->rating . ' / 5',
                'comment' => $r->comment,
            ]);

        return $data;
    }

    // Only approved providers, with the rating numbers
    private function approved()
    {
        return ProviderProfile::query()
            ->where('status', 'approved')
            ->with(['user:id,name', 'category:id,name'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');
    }

    private function format(ProviderProfile $p): array
    {
        return [
            'id'       => $p->id,
            'name'     => $p->user->name,
            'initials' => $this->initials($p->user->name),
            'title'    => $p->title,
            'category' => $p->category->name,
            'rating'   => $p->reviews_avg_rating ? round($p->reviews_avg_rating, 1) : null,
            'reviews'  => $p->reviews_count,
            'location' => $p->location,
            'price'    => (float) $p->price_from,
            'unit'     => $p->price_unit,
            'bio'      => $p->bio,
        ];
    }

    private function initials(string $name): string
    {
        return collect(explode(' ', $name))
            ->filter()
            ->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    }
}