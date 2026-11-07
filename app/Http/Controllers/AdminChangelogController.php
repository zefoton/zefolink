<?php

namespace App\Http\Controllers;

use App\Models\Changelog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminChangelogController extends Controller
{
    /**
     * Display a listing of changelogs in admin panel.
     */
    public function index(Request $request): View
    {
        $query = Changelog::query();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('version', "%{$search}%")
                    ->orWhereLike('summary', "%{$search}%")
                    ->orWhereLike('badge', "%{$search}%");
            });
        }

        $changelogs = $query
            ->orderByDesc('release_date')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.changelogs.index', compact('changelogs'));
    }

    /**
     * Show the form for creating a new changelog.
     */
    public function create(): View
    {
        return view('admin.changelogs.create', [
            'changelog' => new Changelog([
                'release_date' => now()->format('Y-m-d'),
                'is_published' => true,
                'changes' => [
                    ['category' => 'Fitur Baru', 'icon' => 'sparkles', 'title' => '', 'description' => ''],
                ],
            ]),
        ]);
    }

    /**
     * Store a newly created changelog in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateChangelog($request);

        Changelog::create($data);

        return redirect()->route('admin.changelogs.index')
            ->with('status', "Catatan rilis {$data['version']} berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified changelog.
     */
    public function edit(Changelog $changelog): View
    {
        return view('admin.changelogs.edit', compact('changelog'));
    }

    /**
     * Update the specified changelog in storage.
     */
    public function update(Request $request, Changelog $changelog): RedirectResponse
    {
        $data = $this->validateChangelog($request);

        $changelog->update($data);

        return redirect()->route('admin.changelogs.index')
            ->with('status', "Catatan rilis {$changelog->version} berhasil diperbarui.");
    }

    /**
     * Remove the specified changelog from storage.
     */
    public function destroy(Changelog $changelog): RedirectResponse
    {
        $version = $changelog->version;
        $changelog->delete();

        return redirect()->route('admin.changelogs.index')
            ->with('status', "Catatan rilis {$version} berhasil dihapus.");
    }

    /**
     * Validate request inputs and sanitize changes list.
     *
     * @return array<string, mixed>
     */
    protected function validateChangelog(Request $request): array
    {
        $validated = $request->validate([
            'version' => ['required', 'string', 'max:50'],
            'release_date' => ['required', 'date'],
            'badge' => ['nullable', 'string', 'max:50'],
            'is_published' => ['nullable', 'boolean'],
            'summary' => ['nullable', 'string'],
            'note' => ['nullable', 'string'],
            'changes' => ['nullable', 'array'],
            'changes.*.category' => ['nullable', 'string', 'max:100'],
            'changes.*.icon' => ['nullable', 'string', 'max:50'],
            'changes.*.title' => ['nullable', 'string', 'max:255'],
            'changes.*.description' => ['nullable', 'string'],
        ], [
            'version.required' => 'Nomor versi wajib diisi (mis. v1.5.0).',
            'release_date.required' => 'Tanggal rilis wajib diisi.',
            'release_date.date' => 'Format tanggal rilis tidak valid.',
        ]);

        $filteredChanges = [];
        if (! empty($validated['changes']) && is_array($validated['changes'])) {
            foreach ($validated['changes'] as $item) {
                $title = trim($item['title'] ?? '');
                $description = trim($item['description'] ?? '');
                if ($title !== '' || $description !== '') {
                    $filteredChanges[] = [
                        'category' => trim($item['category'] ?? 'Perubahan') ?: 'Perubahan',
                        'icon' => trim($item['icon'] ?? 'sparkles') ?: 'sparkles',
                        'title' => $title,
                        'description' => $description,
                    ];
                }
            }
        }

        return [
            'version' => trim($validated['version']),
            'release_date' => $validated['release_date'],
            'badge' => trim($validated['badge'] ?? '') ?: null,
            'is_published' => $request->boolean('is_published'),
            'summary' => trim($validated['summary'] ?? '') ?: null,
            'note' => trim($validated['note'] ?? '') ?: null,
            'changes' => $filteredChanges,
        ];
    }
}
