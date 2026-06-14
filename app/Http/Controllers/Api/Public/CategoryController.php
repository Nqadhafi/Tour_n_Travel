<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::active()
            ->withCount(['activePackages'])
            ->get()
            ->map(fn($c) => [
                'id'             => $c->id,
                'name'           => $c->name,
                'slug'           => $c->slug,
                'icon'           => $c->icon,
                'image'          => $c->image ? asset('storage/' . $c->image) : null,
                'packages_count' => $c->active_packages_count,
            ]);

        return response()->json(['success' => true, 'data' => $categories]);
    }
}
