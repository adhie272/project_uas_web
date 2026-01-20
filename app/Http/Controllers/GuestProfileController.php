<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

/**
 * Controller untuk menangani edit profil tanpa login menggunakan token
 */
class GuestProfileController extends Controller
{
    /**
     * Menampilkan form edit profil berdasarkan token
     * 
     * @param string $token
     * @return \Illuminate\View\View
     */
    public function edit($token)
    {
        // Cari user berdasarkan token
        $user = User::where('profile_token', $token)->first();
        
        if (!$user) {
            abort(404, 'Token tidak valid atau sudah kadaluarsa.');
        }
        
        return view('Public.guest_profile_edit', compact('user', 'token'));
    }
    
    /**
     * Update profil user berdasarkan token
     * 
     * @param Request $request
     * @param string $token
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $token)
    {
        // Cari user berdasarkan token
        $user = User::where('profile_token', $token)->first();
        
        if (!$user) {
            abort(404, 'Token tidak valid atau sudah kadaluarsa.');
        }
        
        // Validasi input
        $request->validate([
            'name' => 'required|max:255',
            'nickname' => 'nullable|max:100',
            'profesi' => 'nullable|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'photo' => 'nullable|image|max:2048',
        ]);
        
        // Siapkan data untuk update
        $data = [
            'name' => $request->name,
            'nickname' => $request->nickname,
            'profesi' => $request->profesi,
            'email' => $request->email,
        ];
        
        // Update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        // Upload foto jika ada
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            
            $path = $request->file('photo')->store('avatars', 'public');
            $data['photo'] = $path;
        }
        
        // Update user
        $user->update($data);
        
        return redirect()->route('guest.profile.edit', ['token' => $token])
                        ->with('success', 'Profil berhasil diperbarui!');
    }
}
