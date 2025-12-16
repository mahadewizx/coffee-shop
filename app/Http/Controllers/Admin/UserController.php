<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua user dengan role 'user', pakai pagination
        $users = User::where('role', 'user')->orderBy('created_at', 'desc')->paginate(10);

        // Total user
        $total = User::where('role', 'user')->count();

        return view('admin.users.index', compact('users', 'total'));
    }
}
