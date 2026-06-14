<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Category;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    protected function formatPackage(Package $p, bool $detail = false): array
    {
        $locale = request()->header('Accept-Language', 'en') === 'id' ? 'id' : 'en';

        $base = [
            'id'             => $p->id,
            'name'           => $p->name,
            'slug'           => $p->slug,
            'tagline'        => $p->tagline,
            'duration_days'  => $p->duration_days,
            'duration_nights'=> $p->duration_nights,
            'duration_label' => $p->duration_label,
            'price_from'     => $p->price_from,
            'is_featured'    => $p->is_featured,
            'thumbnail'      => $p->thumbnail ? asset('storage/' . $p->thumbnail) : null,
            'category'       => $p->category ? [
                'id'   => $p->category->id,
                'name' => $p->category->name,
                'icon' => $p->category->icon,
                'slug' => $p->category->slug,
            ] : null,
            'tiers' => $p->activeTiers->map(fn($t) => [
                'id'              => $t->id,
                'name'            => $t->name,
                'min_pax'         => $t->min_pax,
                'max_pax'         => $t->max_pax,
                'price_per_pax'   => $t->price_per_pax,
                'price_max'       => $t->price_max,
                'duration_days'   => $t->duration_days,
                'duration_nights' => $t->duration_nights,
                'price_display'   => $t->price_display,
            ]),
        ];

        if ($detail) {
            $base += [
                'description' => $p->description,
                'highlights'  => $p->highlights,
                'days'        => $p->days->map(fn($d) => [
                    'id'              => $d->id,
                    'day_number'      => $d->day_number,
                    'title'           => $d->title,
                    'description'     => $d->description,
                    'activities'      => $d->activities ?? [],
                    'meals_included'  => $d->meals_included,
                    'accommodation'   => $d->accommodation,
                    'image'           => $d->image ? asset('storage/' . $d->image) : null,
                    'is_time_based'   => $d->isTimeBased(),
                ]),
                'inclusions' => $p->inclusions->map(fn($i) => [
                    'id'      => $i->id,
                    'tier_id' => $i->tier_id,
                    'type'    => $i->type,
                    'content' => $i->content,
                    'icon'    => $i->icon,
                ]),
                'galleries' => $p->galleries->map(fn($g) => [
                    'id'             => $g->id,
                    'image_path'     => asset('storage/' . $g->image_path),
                    'thumbnail_path' => $g->thumbnail_path ? asset('storage/' . $g->thumbnail_path) : null,
                    'caption'        => $g->caption,
                    'is_cover'       => $g->is_cover,
                ]),
                'min_pax'         => $p->min_pax,
                'max_pax_per_day' => $p->max_pax_per_day,
            ];
        }

        return $base;
    }

    public function index(Request $request)
    {
        $query = Package::active()
            ->with(['category', 'activeTiers'])
            ->withCount('galleries');

        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->search) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(name, '$.en')) LIKE ?", ["%$term%"])
                  ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(name, '$.id')) LIKE ?", ["%$term%"]);
            });
        }
        if ($request->sort === 'price_asc')  $query->orderBy('price_from');
        if ($request->sort === 'price_desc') $query->orderByDesc('price_from');
        else $query->orderBy('order')->orderByDesc('is_featured');

        $packages = $query->paginate($request->get('per_page', 12));

        return response()->json([
            'success' => true,
            'data'    => $packages->map(fn($p) => $this->formatPackage($p)),
            'meta'    => [
                'current_page' => $packages->currentPage(),
                'last_page'    => $packages->lastPage(),
                'total'        => $packages->total(),
            ],
        ]);
    }

    public function featured()
    {
        $packages = Package::active()->featured()
            ->with(['category', 'activeTiers'])
            ->orderBy('order')
            ->limit(6)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $packages->map(fn($p) => $this->formatPackage($p)),
        ]);
    }

    public function show($slug)
    {
        $package = Package::active()
            ->where('slug', $slug)
            ->with(['category', 'activeTiers', 'days', 'inclusions', 'galleries'])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data'    => $this->formatPackage($package, detail: true),
        ]);
    }
}
