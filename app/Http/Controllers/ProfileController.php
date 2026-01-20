<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->save();

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diupdate');
    }
}

