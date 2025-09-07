<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SuperadminUserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($q2) use ($q) {
                    $q2->where('name', 'like', "%$q%")
                       ->orWhere('email', 'like', "%$q%")
                       ->orWhere('role', 'like', "%$q%");
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();
        return view('superadmin.users', compact('users', 'q'));
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'in:superadmin,admin,viewer'],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('success', 'Role updated.');
    }

    public function changePassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Password changed.');
    }

    public function destroy(User $user)
    {
        // Prevent self-deletion for safety
        if (Auth::id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}


