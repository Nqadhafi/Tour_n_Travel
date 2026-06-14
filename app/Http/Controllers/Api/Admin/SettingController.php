<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // GET /api/admin/settings
    public function index()
    {
        $settings = Setting::orderBy('group')->orderBy('key')->get()
            ->groupBy('group')
            ->map(fn($group) => $group->map(fn($s) => [
                'key'         => $s->key,
                'value'       => $s->value,
                'type'        => $s->type,
                'label'       => $s->label,
                'description' => $s->description,
            ]));

        return response()->json(['success' => true, 'data' => $settings]);
    }

    // GET /api/admin/settings/{group}
    public function group($group)
    {
        $settings = Setting::where('group', $group)->get()
            ->map(fn($s) => [
                'key'         => $s->key,
                'value'       => $s->value,
                'type'        => $s->type,
                'label'       => $s->label,
                'description' => $s->description,
            ]);

        return response()->json(['success' => true, 'data' => $settings]);
    }

    // POST /api/admin/settings — bulk update
    public function update(Request $request)
    {
        $request->validate(['settings' => 'required|array']);

        foreach ($request->settings as $key => $value) {
            Setting::set($key, $value);
        }

        Setting::clearCache();

        return response()->json(['success' => true, 'message' => 'Settings updated.']);
    }

    // POST /api/admin/settings/upload
    public function upload(Request $request)
    {
        $request->validate([
            'key'  => 'required|string',
            'file' => 'required|file|image|max:2048',
        ]);

        $path = $request->file('file')->store('settings', 'public');
        Setting::set($request->key, $path);

        return response()->json([
            'success' => true,
            'url'     => asset('storage/' . $path),
            'path'    => $path,
        ]);
    }

    // GET /api/public/settings/public — no auth
    public function public()
    {
        $keys = [
            'app_name', 'app_tagline', 'app_logo', 'app_favicon',
            'hero_image', 'about_text',
            'contact_phone', 'contact_whatsapp', 'contact_email', 'contact_address', 'operating_hours',
            'social_instagram', 'social_facebook', 'social_tiktok', 'social_youtube',
            'payment_notes', 'dp_percentage',
            'seo_title', 'seo_description', 'seo_keywords', 'og_image',
        ];

        $data = collect($keys)->mapWithKeys(fn($key) => [
            $key => Setting::get($key),
        ]);

        return response()->json(['success' => true, 'data' => $data]);
    }
}
