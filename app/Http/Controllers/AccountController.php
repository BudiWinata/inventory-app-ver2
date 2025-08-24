<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AccountController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|string|min:6|confirmed', // ← validasi password
        ]);

        // Upload foto jika ada
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/profiles', $filename);
            $validated['profile_photo'] = $filename;

            if ($user->profile_photo && file_exists(storage_path('app/public/profiles/' . $user->profile_photo))) {
                unlink(storage_path('app/public/profiles/' . $user->profile_photo));
            }
        }

        // Update password jika diisi
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        // Update user
        $user->update($validated);

        return redirect()->route('dashboard')->with('success', 'Akun berhasil diperbarui.');
    }
}
