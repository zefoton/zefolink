<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAdController extends Controller
{
    public function index(): View
    {
        $ad = Ad::first();

        return view('admin.ads', compact('ad'));
    }

    public function update(Request $request, ?Ad $ad = null): RedirectResponse
    {
        $data = $request->validate([
            'script' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $ad = Ad::firstOrCreate();

        if (array_key_exists('is_active', $data)) {
            $ad->is_active = (bool) $data['is_active'];
        }

        if (array_key_exists('script', $data)) {
            $ad->script = $data['script'];
        }

        $ad->save();

        return back()->with('status', 'Iklan berhasil disimpan.');
    }
}
