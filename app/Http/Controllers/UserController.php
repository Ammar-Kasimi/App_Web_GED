<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Protected by the 'admin' middleware on the route group in web.php.
    // Admins can't create accounts here - users sign up themselves via
    // /register. This is just for managing roles + existing accounts.

    public function index()
    {
        $users = User::withCount('documents')->get();

        return view('users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin',
            'password' => 'nullable|min:6',
        ]);

        // Prevent an admin from accidentally demoting themselves and
        // losing access with no other admin to fix it.
        if ($user->id === Auth::id() && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Vous ne pouvez pas retirer votre propre rôle admin.']);
        }

        $roleChanged = $user->role !== $data['role'];

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        if ($roleChanged) {
            ActivityLog::log('user_role_changed', 'a changé le rôle de "' . $user->name . '" en ' . $user->role);
        } else {
            ActivityLog::log('user_updated', 'a modifié le compte de "' . $user->name . '"');
        }

        return redirect()->route('users.index')->with('success', 'Utilisateur modifié.');
    }

    public function destroy(User $user)
    {
        // Prevent an admin from deleting their own account by mistake.
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        $name = $user->name;

        $user->delete();

        ActivityLog::log('user_deleted', 'a supprimé l\'utilisateur "' . $name . '"');

        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé.');
    }
}
