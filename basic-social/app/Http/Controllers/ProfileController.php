<?php

namespace App\Http\Controllers;

use App\Models\User;

class ProfileController extends Controller
{
    public function show(string $username)
    {
        $user  = User::where('username', $username)->firstOrFail();
        $posts = $user->posts()->latest()->get();

        return view('profile.show', compact('user', 'posts'));
    }
}
