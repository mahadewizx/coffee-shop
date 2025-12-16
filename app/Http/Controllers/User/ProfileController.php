<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Auth::user()->profile;
        return view('user.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'phone'   => 'required|digits_between:10,15',
        ]);

        $profile = Auth::user()->profile;
        if (!$profile) {
            Auth::user()->profile()->create($request->only('address','phone'));
        } else {
            $profile->update($request->only('address','phone'));
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
