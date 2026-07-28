<?php

namespace App\Http\Controllers;

use App\Models\Biolink;
use App\Models\Click;
use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Http\Request;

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
}
