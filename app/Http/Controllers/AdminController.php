<?php

namespace App\Http\Controllers;

use App\Models\Biolink;
use App\Models\Click;
use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'shortlinks' => Shortlink::count(),
            'biolinks' => Biolink::count(),
            'clicks' => Click::count(),
            'clicks_today' => Click::where('created_at', '>=', today())->count(),
        ];

        $recentUsers = User::latest()->limit(8)->get();
        $topLinks = Shortlink::with('user')->orderByDesc('click_count')->limit(8)->get();

        return view('admin.index', compact('stats', 'recentUsers', 'topLinks'));
    }

    public function users(Request $request)
    {
        $query = User::withCount('shortlinks');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users-form', ['user' => null]);
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['user', 'admin'])],
            'plan' => ['required', Rule::in(['free', 'pro', 'business'])],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['username'] = $data['username'] ?? explode('@', $data['email'])[0];

        User::create($data);

        return redirect()->route('admin.users')->with('status', 'Pengguna baru berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users-form', ['user' => $user]);
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['user', 'admin'])],
            'plan' => ['required', Rule::in(['free', 'pro', 'business'])],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $data['username'] = $data['username'] ?? explode('@', $data['email'])[0];

        $user->update($data);

        return redirect()->route('admin.users')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function showUser(User $user)
    {
        $user->loadCount('shortlinks');
        $user->load('biolink');
        $shortlinks = $user->shortlinks()->latest()->limit(20)->get();

        return view('admin.user-show', compact('user', 'shortlinks'));
    }

    /**
     * Toggle a user's role between user and admin.
     */
    public function toggleRole(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa mengubah role sendiri.');

        $user->update(['role' => $user->isAdmin() ? 'user' : 'admin']);

        return back()->with('status', "Role {$user->email} diubah menjadi {$user->role}.");
    }

    /**
     * Delete a user account (for violating the terms of service).
     */
    public function destroyUser(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa menghapus akun sendiri.');

        $request->validate(['reason' => ['required', 'string', 'max:500']]);

        $email = $user->email;
        // Cascades to shortlinks & biolink via FK constraints.
        $user->delete();

        return redirect()->route('admin.users')
            ->with('status', "Akun {$email} dihapus. Alasan: ".$request->input('reason'));
    }

    public function shortlinks(Request $request)
    {
        $query = Shortlink::with('user');

        if ($search = $request->string('search')->toString()) {
            $query->where('short_code', 'like', "%{$search}%")
                ->orWhere('original_url', 'like', "%{$search}%");
        }

        $shortlinks = $query->latest()->paginate(20)->withQueryString();

        return view('admin.shortlinks', compact('shortlinks'));
    }

    public function destroyShortlink(Shortlink $shortlink)
    {
        $shortlink->delete();

        return back()->with('status', 'Shortlink dihapus oleh admin.');
    }

    public function settings()
    {
        $baseUrl = \App\Models\Setting::where('key', 'base_url')->value('value')
            ?? config('shortlink.base_url');

        return view('admin.settings', compact('baseUrl'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'base_url' => ['required', 'url', 'max:255'],
        ]);

        \App\Models\Setting::updateOrCreate(
            ['key' => 'base_url'],
            ['value' => rtrim($data['base_url'], '/'), 'type' => 'string']
        );

        return back()->with('status', 'Pengaturan berhasil disimpan.');
    }
}
