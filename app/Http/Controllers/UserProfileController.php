<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    public function show()
    {
        $profile = Auth::user()->profile;
        return view('profile.index', compact('profile'));
    }

    public function edit()
    {
        $profile = Auth::user()->profile;
        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'bio' => 'string',
            'number_phone' => 'integer|nullable'
        ]);

        $profile = Auth::user()->profile;
        $profile->update($request->only('bio', 'number_phone'));

        return redirect()->route('dashboard')->with('success', 'Profile Updated!');
    }
}
