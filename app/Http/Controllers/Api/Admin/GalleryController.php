<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GalleryController extends Controller
{
    /**
     * GET /api/admin/packages/{id}/gallery
     */
    public function index($id)
    {
        $package = Package::findOrFail($id);
        return response()->json([
            'success' => true,
            'data'    => $package->galleries
        ]);
    }

    /**
     * POST /api/admin/packages/{id}/gallery
     */
    public function store(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // max 5MB
        ]);

        $file = $request->file('file');
        
        // Use Intervention Image v3
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());

        // Resize if width > 1200px
        $image->scaleDown(width: 1200);

        // Convert to WebP for better compression
        $encoded = $image->toWebp(quality: 80);

        $filename = 'package_' . $package->id . '_' . uniqid() . '.webp';
        $path = 'packages/gallery/' . $filename;

        Storage::disk('public')->put($path, $encoded->toString());

        $gallery = $package->galleries()->create([
            'image_path' => $path,
            'is_cover'   => false, // wait, maybe set to true if it's the first one?
            'order'      => $package->galleries()->count(),
        ]);

        // If it's the only image and package has no thumbnail, set as cover
        if ($package->galleries()->count() === 1 && empty($package->thumbnail)) {
            $package->update(['thumbnail' => $path]);
            $gallery->update(['is_cover' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil diunggah',
            'data'    => $gallery
        ]);
    }

    /**
     * PATCH /api/admin/packages/{id}/gallery/reorder
     */
    public function reorder(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:galleries,id',
        ]);

        foreach ($request->order as $index => $galleryId) {
            Gallery::where('package_id', $package->id)
                ->where('id', $galleryId)
                ->update(['order' => $index]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Urutan gambar berhasil diperbarui'
        ]);
    }

    /**
     * DELETE /api/admin/packages/{id}/gallery/{gid}
     */
    public function destroy($id, $gid)
    {
        $package = Package::findOrFail($id);
        $gallery = $package->galleries()->findOrFail($gid);

        // Delete file
        if (Storage::disk('public')->exists($gallery->image_path)) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        // If it was cover, reset package thumbnail
        if ($gallery->is_cover) {
            $package->update(['thumbnail' => null]);
            // Maybe find next one?
            $next = $package->galleries()->where('id', '!=', $gid)->orderBy('order')->first();
            if ($next) {
                $next->update(['is_cover' => true]);
                $package->update(['thumbnail' => $next->image_path]);
            }
        }

        $gallery->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil dihapus'
        ]);
    }

    /**
     * PATCH /api/admin/packages/{id}/gallery/{gid}/cover
     */
    public function setCover($id, $gid)
    {
        $package = Package::findOrFail($id);
        
        // Reset old cover
        $package->galleries()->update(['is_cover' => false]);

        $gallery = $package->galleries()->findOrFail($gid);
        $gallery->update(['is_cover' => true]);

        // Update package thumbnail
        $package->update(['thumbnail' => $gallery->image_path]);

        return response()->json([
            'success' => true,
            'message' => 'Cover utama berhasil diatur'
        ]);
    }
}
