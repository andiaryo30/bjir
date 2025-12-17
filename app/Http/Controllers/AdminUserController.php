<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = User::role('admin')->latest()->paginate(10);
        return view('admin-users.index', compact('admins'));
    }

    public function create()
    {
        return view('admin-users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $admin = User::create($validated);
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        return redirect()->route('admin-users.index')->with('success', 'User admin berhasil dibuat.');
    }

    public function edit(User $admin_user)
    {
        return view('admin-users.edit', ['admin' => $admin_user]);
    }

    public function update(Request $request, User $admin_user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $admin_user->id],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $admin_user->update($data);

        return redirect()->route('admin-users.index')->with('success', 'User admin berhasil diperbarui.');
    }

    public function destroy(User $admin_user)
    {
        if (Auth::id() === $admin_user->id) {
            return redirect()->route('admin-users.index')->with('success', 'Tidak dapat menghapus akun sendiri.');
        }

        $admin_user->delete();

        return redirect()->route('admin-users.index')->with('success', 'User admin berhasil dihapus.');
    }
}
