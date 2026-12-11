<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ProviderProfile;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function providers(Request $request)
    {
        $query = ProviderProfile::query()
            ->with(['user:id,name,email,phone', 'category:id,name'])
            ->withCount('serviceRequests')
            ->withAvg('reviews', 'rating');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($q = $request->query('q')) {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%"));
            });
        }

        return $query->latest()->get()->map(fn ($p) => [
            'id'       => $p->id,
            'name'     => $p->user->name,
            'email'    => $p->user->email,
            'phone'    => $p->user->phone,
            'title'    => $p->title,
            'category' => $p->category->name,
            'location' => $p->location,
            'status'   => $p->status,
            'requests' => $p->service_requests_count,
            'rating'   => $p->reviews_avg_rating ? round($p->reviews_avg_rating, 1) : null,
            'joined'   => $p->created_at->format('d M Y'),
        ])->values();
    }

    public function customers(Request $request)
    {
        $query = User::where('role', 'customer')->withCount('serviceRequests');

        if ($q = $request->query('q')) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }

        return $query->latest()->get()->map(fn ($u) => [
            'id'       => $u->id,
            'name'     => $u->name,
            'email'    => $u->email,
            'phone'    => $u->phone,
            'requests' => $u->service_requests_count,
            'joined'   => $u->created_at->format('d M Y'),
        ])->values();
    }

    public function requests(Request $request)
    {
        $query = ServiceRequest::withDetails()->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return $query->take(100)->get()->map->present()->values();
    }

    public function categories()
    {
        return Category::withCount('providerProfiles')
            ->orderBy('name')
            ->get()
            ->map(fn ($c) => [
                'id'        => $c->id,
                'name'      => $c->name,
                'providers' => $c->provider_profiles_count,
            ])
            ->values();
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        $slug = Str::slug($data['name']);
        abort_if(Category::where('slug', $slug)->exists(), 422, 'This name is too close to another service.');

        $category = Category::create(['name' => $data['name'], 'slug' => $slug]);

        return response()->json(['id' => $category->id, 'name' => $category->name, 'providers' => 0], 201);
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);

        $slug = Str::slug($data['name']);
        abort_if(
            Category::where('slug', $slug)->where('id', '!=', $category->id)->exists(),
            422,
            'This name is too close to another service.'
        );

        $category->update(['name' => $data['name'], 'slug' => $slug]);

        return ['id' => $category->id, 'name' => $category->name];
    }

    public function destroyCategory(Category $category)
    {
        abort_if($category->providerProfiles()->exists(), 422, 'This service has providers. You cannot delete it.');

        $category->delete();

        return response()->noContent();
    }
}