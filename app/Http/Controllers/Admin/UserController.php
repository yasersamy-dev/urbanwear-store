<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\Admin\UserServices;
use App\Http\Requests\Admin\UpdateUserRequest;

class UserController extends Controller
{
    public function __construct(
        private UserServices $userServices
    )
    {
    }
    public function index(Request $request)
{
    $users = $this->userServices->index(
        $request->only(['search' , 'role' , 'status'])
    );

    return view('admin.users.index', compact('users'));
}

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated');
    }
}
