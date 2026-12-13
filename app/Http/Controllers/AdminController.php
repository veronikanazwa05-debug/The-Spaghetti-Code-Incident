<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage', User::class);

        return view('admin.index', [
            'users' => User::orderBy('id')->get(),
            'projects' => Project::with('client')->latest('id')->get(),
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage', User::class);

        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun sendiri.');
        }

        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        $user->update($data);

        return back()->with('status', 'Peran user diubah.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage', User::class);

        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete(); // proyek dan penawarannya ikut terhapus lewat foreign key cascade

        return back()->with('status', 'User dihapus.');
    }
}
