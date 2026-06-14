<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    /**
     * GET /api/admin/packages
     */
    public function index()
    {
        $packages = Package::with('category')->orderBy('order')->get();
        return response()->json([
            'success' => true,
            'data'    => $packages
        ]);
    }

    /**
     * POST /api/admin/packages
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'name'             => 'required|array',
            'name.en'          => 'required|string',
            'duration_days'    => 'required|integer|min:1',
            'duration_nights'  => 'required|integer|min:0',
        ]);

        $data = $request->all();
        // Generate slug from english name
        $data['slug'] = Str::slug($request->name['en'] . '-' . uniqid());
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);

        $package = Package::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil dibuat',
            'data'    => $package
        ]);
    }

    /**
     * GET /api/admin/packages/{id}
     */
    public function show($id)
    {
        $package = Package::with(['category', 'days', 'tiers', 'inclusions', 'galleries'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data'    => $package
        ]);
    }

    /**
     * PUT /api/admin/packages/{id}
     */
    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'name'             => 'required|array',
            'name.en'          => 'required|string',
            'duration_days'    => 'required|integer|min:1',
            'duration_nights'  => 'required|integer|min:0',
        ]);

        $data = $request->except(['slug', 'price_from']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);

        $package->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Informasi paket berhasil diperbarui',
            'data'    => $package
        ]);
    }

    /**
     * DELETE /api/admin/packages/{id}
     */
    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil dihapus'
        ]);
    }

    /**
     * PATCH /api/admin/packages/{id}/toggle
     */
    public function toggle($id)
    {
        $package = Package::findOrFail($id);
        $package->update(['is_active' => !$package->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $package->is_active
        ]);
    }

    /**
     * PATCH /api/admin/packages/{id}/featured
     */
    public function toggleFeatured($id)
    {
        $package = Package::findOrFail($id);
        $package->update(['is_featured' => !$package->is_featured]);

        return response()->json([
            'success' => true,
            'is_featured' => $package->is_featured
        ]);
    }

    /**
     * POST /api/admin/packages/{id}/days
     */
    public function storeDays(Request $request, $id)
    {
        $package = Package::findOrFail($id);
        
        $request->validate([
            'days' => 'array'
        ]);

        // Upsert logic: Delete days not in the request, update existing, create new
        $incomingIds = collect($request->days)->pluck('id')->filter()->toArray();
        $package->days()->whereNotIn('id', $incomingIds)->delete();

        foreach ($request->days as $index => $dayData) {
            $package->days()->updateOrCreate(
                ['id' => $dayData['id'] ?? null],
                [
                    'day_number'  => $dayData['day_number'] ?? ($index + 1),
                    'title'       => $dayData['title'] ?? null,
                    'description' => $dayData['description'] ?? null,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Itinerary (Days) berhasil diperbarui'
        ]);
    }

    /**
     * POST /api/admin/packages/{id}/tiers
     */
    public function storeTiers(Request $request, $id)
    {
        $package = Package::findOrFail($id);
        
        $request->validate([
            'tiers' => 'array'
        ]);

        $incomingIds = collect($request->tiers)->pluck('id')->filter()->toArray();
        $package->tiers()->whereNotIn('id', $incomingIds)->delete();

        foreach ($request->tiers as $index => $tierData) {
            $package->tiers()->updateOrCreate(
                ['id' => $tierData['id'] ?? null],
                [
                    'name'           => $tierData['name'] ?? null,
                    'min_pax'        => $tierData['min_pax'] ?? 1,
                    'max_pax'        => $tierData['max_pax'] ?? 99,
                    'price_per_pax'  => $tierData['price_per_pax'] ?? 0,
                    'duration_days'  => $tierData['duration_days'] ?? null,
                    'duration_nights'=> $tierData['duration_nights'] ?? null,
                    'is_active'      => $tierData['is_active'] ?? true,
                    'order'          => $tierData['order'] ?? $index,
                ]
            );
        }

        // Sync price_from
        $package->syncPriceFrom();

        return response()->json([
            'success' => true,
            'message' => 'Pricing Tiers berhasil diperbarui'
        ]);
    }

    /**
     * POST /api/admin/packages/{id}/inclusions
     */
    public function storeInclusions(Request $request, $id)
    {
        $package = Package::findOrFail($id);
        
        $request->validate([
            'inclusions' => 'array'
        ]);

        $incomingIds = collect($request->inclusions)->pluck('id')->filter()->toArray();
        $package->inclusions()->whereNotIn('id', $incomingIds)->delete();

        foreach ($request->inclusions as $index => $incData) {
            $package->inclusions()->updateOrCreate(
                ['id' => $incData['id'] ?? null],
                [
                    'tier_id'     => $incData['tier_id'] ?? null,
                    'type'        => $incData['type'] ?? 'included', // included/excluded
                    'description' => $incData['description'] ?? null,
                    'order'       => $incData['order'] ?? $index,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Inclusions & Exclusions berhasil diperbarui'
        ]);
    }

    public function fromTemplate(Request $request)
    {
        // For future templating feature
        return response()->json(['success' => false, 'message' => 'Not yet implemented']);
    }
}
