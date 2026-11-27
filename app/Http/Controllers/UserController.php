<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

// Staff accounts (administrator only)
class UserController extends Controller
{
    public function index()
    {
        return User::orderBy('id')->get(['id', 'name', 'email', 'role']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:guard,manager,admin',
            'password' => 'required|string|min:6',
        ]);

        return User::create($data);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'You cannot remove your own account.'], 422);
        }

        $user->delete();
        return response()->json(['ok' => true]);
    }
}
