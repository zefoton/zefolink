<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DomainContext;
use App\Models\Biolink;
use App\Models\BiolinkItem;
use App\Services\AnalyticsExportService;
use App\Services\AnalyticsService;
use App\Support\ActivityLogger;
use App\Support\BiolinkTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BiolinkController extends Controller
{
    use DomainContext;

    public function __construct(protected AnalyticsService $analytics) {}

    /**
     * Biolink settings editor. Creates the biolink on first save.
     */
    public function edit(Request $request)
    {
        $user = $request->user();
        $ctx = $this->domainContext($user);
        $biolink = $ctx['biolink'];

        // Pre-resolve appearance colors so the settings editor can render
        // swatches / pickers with the currently-saved values. Defaults live in
        // BiolinkTheme so the editor and the public renderer never drift apart.
        $bgColor = $biolink?->background_color ?: BiolinkTheme::defaultBackground($biolink);
        $secondary = $biolink?->secondary_color ?: BiolinkTheme::defaultSecondary($biolink);
        $btnColor = $biolink?->button_color ?: BiolinkTheme::defaultButton($biolink);
        $btnText = $biolink?->button_text_color ?: BiolinkTheme::autoButtonText($btnColor);
        $textColor = $biolink?->text_color ?: BiolinkTheme::defaultText($biolink);
        $theme = $biolink?->theme ?? 'classic';

        return view('dashboard.biolink.settings', $ctx + [
            'bgColor' => $bgColor,
            'secondary' => $secondary,
            'btnColor' => $btnColor,
            'btnText' => $btnText,
            'textColor' => $textColor,
            'theme' => $theme,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $biolink = $user->biolink;

        $rules = [
            'display_name' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:500'],
            'background_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            // v1.4.0 — design presets + color pickers replace the free-form
            // custom CSS gradient input (background_gradient is no longer
            // editable/persisted from this form).
            'theme' => ['nullable', Rule::in(BiolinkTheme::THEMES)],
            'button_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'button_text_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'button_style' => ['required', Rule::in(['solid', 'outline', 'gradient', 'rounded'])],
            'theme_mode' => ['required', Rule::in(['light', 'dark'])],
            'font_family' => ['nullable', Rule::in(['sans', 'serif', 'mono', 'poppins', 'jakarta'])],
            'buttons_align' => ['nullable', Rule::in(['center', 'left'])],
            'profile_image' => ['nullable', 'max:3072'],
        ];

        $data = $request->validate($rules);

        $appearance = [
            'button_style' => $data['button_style'],
            'theme_mode' => $data['theme_mode'],
            'font_family' => $data['font_family'] ?? 'sans',
            'buttons_align' => $data['buttons_align'] ?? 'center',
            'theme' => $data['theme'] ?? 'classic',
            'button_color' => $data['button_color'] ?? null,
            'button_text_color' => $data['button_text_color'] ?? null,
            'text_color' => $data['text_color'] ?? null,
            'secondary_color' => $data['secondary_color'] ?? null,
        ];

        if (! $biolink) {
            $biolink = $user->biolink()->create($appearance + [
                'display_name' => $data['display_name'] ?? $user->name,
                'bio' => $data['bio'] ?? null,
                'background_color' => $data['background_color'] ?? null,
                'background_gradient' => null,
                'profile_image' => $this->storeProfileImage($request),
            ]);
        } else {
            $updateData = $appearance + [
                'display_name' => $data['display_name'] ?? $biolink->display_name,
                'bio' => $data['bio'] ?? null,
                'background_color' => $data['background_color'] ?? $biolink->background_color,
                'background_gradient' => null,
            ];

            if ($request->hasFile('profile_image')) {
                $this->deleteProfileImage($biolink);
                $updateData['profile_image'] = $this->storeProfileImage($request);
            }

            $biolink->update($updateData);
        }

        ActivityLogger::log($user, 'biolink.update', 'Tampilan biolink diperbarui', [
            'theme' => $data['theme'] ?? 'classic',
        ]);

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

        // Verify file size (3MB = 3072KB)
        if ($file->getSize() > 3 * 1024 * 1024) {
            abort(422, 'File terlalu besar. Maksimal 3MB.');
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
        $filename = Str::random(40).'.png';
        $relativePath = 'biolink/avatars/'.$filename;
        $absolutePath = storage_path('app/public/'.$relativePath);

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
            $path = storage_path('app/public/'.$biolink->profile_image);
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

        $data = $this->validateItem($request);

        $biolink->items()->create($data + [
            'order' => (int) $biolink->items()->max('order') + 1,
        ]);

        ActivityLogger::log($request->user(), 'biolink.item.create', 'Konten baru ditambahkan ke biolink');

        return back()->with('status', 'Link ditambahkan.');
    }

    public function updateItem(Request $request, BiolinkItem $item)
    {
        $this->authorizeItem($request, $item);

        $data = $this->validateItem($request);

        $item->update($data);

        ActivityLogger::log($request->user(), 'biolink.item.update', "Konten {$item->title} diperbarui");

        return back()->with('status', 'Link diperbarui.');
    }

    /**
     * Validate the common fields plus the type-specific content payload.
     */
    protected function validateItem(Request $request): array
    {
        $type = $request->input('type', 'link');

        if (! in_array($type, BiolinkItem::TYPES, true)) {
            $type = 'link';
        }

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(BiolinkItem::TYPES)],
            'icon' => ['nullable', Rule::in(config('icons.all'))],
            'icon_color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];

        $request->merge(['type' => $type]);

        if (in_array($type, ['link', 'social', 'donate'], true)) {
            $rules['url'] = ['required', 'url:http,https', 'max:2048'];
        } else {
            $rules['url'] = ['nullable', 'url:http,https', 'max:2048'];
        }

        $platforms = config('icons.brands');

        switch ($type) {
            case 'social':
                $rules['platform'] = ['required', Rule::in($platforms)];
                break;
            case 'contact':
                $rules['contact_email'] = ['nullable', 'email', 'max:255'];
                $rules['contact_phone'] = ['nullable', 'string', 'max:30'];
                $rules['contact_whatsapp'] = ['nullable', 'string', 'max:30'];
                $rules['contact_address'] = ['nullable', 'string', 'max:500'];
                break;
        }

        $data = $request->validate($rules);

        $data['type'] = $type;
        $data['url'] = $data['url'] ?? null;
        $data['content'] = $this->buildContent($type, $data);

        unset($data['platform'], $data['contact_email'], $data['contact_phone'], $data['contact_whatsapp'], $data['contact_address']);

        return $data;
    }

    protected function buildContent(string $type, array $data): ?array
    {
        return match ($type) {
            'social' => ['platform' => $data['platform'] ?? 'instagram'],
            'contact' => [
                'email' => $data['contact_email'] ?? null,
                'phone' => $data['contact_phone'] ?? null,
                'whatsapp' => $data['contact_whatsapp'] ?? null,
                'address' => $data['contact_address'] ?? null,
            ],
            default => null,
        };
    }

    public function toggleItem(Request $request, BiolinkItem $item)
    {
        $this->authorizeItem($request, $item);
        $item->update(['is_visible' => ! $item->is_visible]);

        ActivityLogger::log($request->user(), 'biolink.item.toggle', "Konten {$item->title} di-".($item->is_visible ? 'tampilkan' : 'sembunyikan'));

        return back();
    }

    public function destroyItem(Request $request, BiolinkItem $item)
    {
        $this->authorizeItem($request, $item);
        $item->delete();

        ActivityLogger::log($request->user(), 'biolink.item.delete', 'Konten biolink dihapus');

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
            // SortableJS posts item IDs (ordered UUIDs), not integers.
            'order.*' => ['string', 'distinct'],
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

    /**
     * Export biolink analytics as CSV or PDF.
     */
    public function export(Request $request, AnalyticsExportService $exporter)
    {
        $biolink = $request->user()->biolink;
        abort_if(! $biolink, 403);

        $itemIds = $biolink->items()->pluck('id')->all();

        $sections = $exporter->sections($itemIds, 'biolink');
        array_unshift($sections, [
            'name' => 'Profil',
            'headers' => ['Metrik', 'Nilai'],
            'rows' => [
                ['Profile views', $biolink->view_count],
            ],
        ]);

        return $exporter->respond($request, 'analytics-biolink-'.$biolink->username, $sections, 'Analytics Biolink @'.$biolink->username);
    }

    protected function authorizeItem(Request $request, BiolinkItem $item): void
    {
        abort_if(! $request->user()->biolink || $item->biolink_id !== $request->user()->biolink->id, 403);
    }
}
