<?php

namespace App\Services\Admin;
use App\Models\User;

class UserServices
{
    public function index(array $data)
    {
    $query = User::query();

    if (!empty($data['search'])){
        $search = trim($data['search']);

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    if (!empty($data['role'])) {
        $query->where('role', $data['role']);
    }

    if (!empty($data['status'])) {
        $query->where('status', $data['status']);
    }

    return $query
        ->latest()
        ->paginate(10)
        ->withQueryString();
    }   
}
