<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
{
    $query = User::query();

    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    if ($request->filled('role')) {
        $query->where('role', $request->role);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $users = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.users.index', compact('users'));
}

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'role' => 'required|in:user,admin',
            'status' => 'required|in:active,suspended',
        ]);

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated');
    }
}
