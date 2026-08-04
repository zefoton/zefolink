<?php

namespace App\Http\Controllers;

use App\Models\Biolink;
use App\Models\BiolinkItem;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BiolinkController extends Controller
{
    public function __construct(protected AnalyticsService $analytics)
    {
    }

    /**
     * Biolink settings editor. Creates the biolink on first save.
     */
    public function edit(Request $request)
    {
        $biolink = $request->user()->biolink;

        return view('dashboard.biolink.settings', compact('biolink'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $biolink = $user->biolink;

        $rules = [
            'display_name' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:500'],
            'background_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background_gradient' => ['nullable', 'string', 'max:255'],
            'button_style' => ['required', Rule::in(['solid', 'outline', 'gradient', 'rounded'])],
            'theme_mode' => ['required', Rule::in(['light', 'dark'])],
            'profile_image' => ['nullable', 'max:1024'],
        ];

        // Username can only be set on creation.
        if (! $biolink) {
            $rules['username'] = [
                'required', 'string', 'min:3', 'max:100',
                'regex:/^[A-Za-z0-9_.]+$/',
                Rule::unique('biolinks', 'username'),
            ];
        }

        $data = $request->validate($rules);

        if (! $biolink) {
            $biolink = $user->biolink()->create([
                'username' => strtolower($data['username']),
                'display_name' => $data['display_name'] ?? $user->name,
                'bio' => $data['bio'] ?? null,
                'background_color' => $data['background_color'] ?? '#ffffff',
                'background_gradient' => $data['background_gradient'] ?? null,
                'button_style' => $data['button_style'],
                'theme_mode' => $data['theme_mode'],
                'profile_image' => $this->storeProfileImage($request),
            ]);
        } else {
            $updateData = [
                'display_name' => $data['display_name'] ?? $biolink->display_name,
                'bio' => $data['bio'] ?? null,
                'background_color' => $data['background_color'] ?? $biolink->background_color,
                'background_gradient' => $data['background_gradient'] ?? null,
                'button_style' => $data['button_style'],
                'theme_mode' => $data['theme_mode'],
            ];

            if ($request->hasFile('profile_image')) {
                $this->deleteProfileImage($biolink);
                $updateData['profile_image'] = $this->storeProfileImage($request);
            }

            $biolink->update($updateData);
        }

        return redirect()->route('biolink.edit')->with('status', 'Biolink disimpan. URL kamu: '.$biolink->publicUrl());
    }

    /**
     * Securely store a PNG profile image without relying on fileinfo.
     */
    private function storeProfileImage(Request $request): ?string
    {
        if (! $request->hasFile('profile_image')) {
            return null;
        }

        $file = $request->file('profile_image');

        // Verify file size (1MB = 1024KB)
        if ($file->getSize() > 1024 * 1024) {
            abort(422, 'File terlalu besar. Maksimal 1MB.');
        }

        // Verify file extension
        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension !== 'png') {
            abort(422, 'Only PNG images are allowed.');
        }

        // Verify PNG magic bytes to prevent disguised uploads
        $handle = fopen($file->getRealPath(), 'rb');
        $bytes = fread($handle, 8);
        fclose($handle);

        if ($bytes !== "\x89PNG\r\n\x1a\n") {
            abort(422, 'Invalid PNG file signature.');
        }

        // Store manually to avoid fileinfo dependency in Flysystem
        $filename = Str::random(40) . '.png';
        $relativePath = 'biolink/avatars/' . $filename;
        $absolutePath = storage_path('app/public/' . $relativePath);

        // Ensure directory exists
        $dir = dirname($absolutePath);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        // Move uploaded file manually
        move_uploaded_file($file->getRealPath(), $absolutePath);

        return $relativePath;
    }

    /**
     * Delete old profile image from storage.
     */
    private function deleteProfileImage(Biolink $biolink): void
    {
        if ($biolink->profile_image) {
            $path = storage_path('app/public/' . $biolink->profile_image);
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }

    /**
     * Manage biolink link items.
     */
    public function links(Request $request)
    {
        $biolink = $request->user()->biolink;

        if (! $biolink) {
            return redirect()->route('biolink.edit')
                ->with('status', 'Buat biolink kamu dulu sebelum menambah link.');
        }

        $items = $biolink->items()->get();

        return view('dashboard.biolink.links', compact('biolink', 'items'));
    }

    public function storeItem(Request $request)
    {
        $biolink = $request->user()->biolink;
        abort_if(! $biolink, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'icon' => ['nullable', 'string', 'max:50'],
            'icon_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $biolink->items()->create([
            'title' => $data['title'],
            'url' => $data['url'],
            'icon' => $data['icon'] ?? null,
            'icon_color' => $data['icon_color'] ?? '#6366f1',
            'order' => (int) $biolink->items()->max('order') + 1,
        ]);

        return back()->with('status', 'Link ditambahkan.');
    }

    public function updateItem(Request $request, BiolinkItem $item)
    {
        $this->authorizeItem($request, $item);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'icon' => ['nullable', 'string', 'max:50'],
            'icon_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $item->update($data);

        return back()->with('status', 'Link diperbarui.');
    }

    public function toggleItem(Request $request, BiolinkItem $item)
    {
        $this->authorizeItem($request, $item);
        $item->update(['is_visible' => ! $item->is_visible]);

        return back();
    }

    public function destroyItem(Request $request, BiolinkItem $item)
    {
        $this->authorizeItem($request, $item);
        $item->delete();

        return back()->with('status', 'Link dihapus.');
    }

    /**
     * Persist a new item ordering (drag & drop).
     */
    public function reorder(Request $request)
    {
        $biolink = $request->user()->biolink;
        abort_if(! $biolink, 403);

        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        foreach ($data['order'] as $position => $id) {
            $biolink->items()->where('id', $id)->update(['order' => $position]);
        }

        return response()->json(['ok' => true]);
    }

    public function preview(Request $request)
    {
        $biolink = $request->user()->biolink;

        if (! $biolink) {
            return redirect()->route('biolink.edit');
        }

        $biolink->load('visibleItems');

        return view('dashboard.biolink.preview', compact('biolink'));
    }

    public function analytics(Request $request)
    {
        $biolink = $request->user()->biolink;

        if (! $biolink) {
            return redirect()->route('biolink.edit');
        }

        $itemIds = $biolink->items()->pluck('id')->all();

        $data = [
            'views' => $biolink->view_count,
            'summary' => $this->analytics->summary($itemIds, 'biolink'),
            'trend' => $this->analytics->trend($itemIds, 14, 'biolink'),
            'devices' => $this->analytics->breakdown($itemIds, 'device_type', 'biolink'),
            'countries' => $this->analytics->breakdown($itemIds, 'country_name', 'biolink'),
        ];

        $topItems = $biolink->items()->orderByDesc('click_count')->limit(10)->get();

        return view('dashboard.biolink.analytics', compact('biolink', 'data', 'topItems'));
    }

    protected function authorizeItem(Request $request, BiolinkItem $item): void
    {
        abort_if(! $request->user()->biolink || $item->biolink_id !== $request->user()->biolink->id, 403);
    }
}
