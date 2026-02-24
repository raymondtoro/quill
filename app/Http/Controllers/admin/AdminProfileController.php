<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    /**
     * Show the admin's profile.
     */
    public function index()
    {
        $admin = Auth::user();

        return view('admin.profile', compact('admin'));
    }

    /**
     * Update the admin's profile info (name, email, alamat).
     */
    public function update(Request $request)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'username'     => 'sometimes|string|max:255',
            'email'        => 'sometimes|email|max:255|unique:users,email,' . $admin->id,
            'nama_lengkap' => 'sometimes|required|string|max:255',
            'alamat'       => 'nullable|string|max:1000',
        ]);

        $admin->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui!',
                'admin'   => $admin,
            ]);
        }

        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update the admin's avatar/profile picture.
     */
    public function updateAvatar(Request $request)
{
    $request->validate([
        'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $admin = Auth::user();

    if ($request->hasFile('avatar')) {
        if ($admin->avatar) {
            Storage::disk('public')->delete($admin->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $admin->avatar = $path;
        $admin->save();
    }

    return response()->json([
        'success' => true,
        'message' => 'Avatar berhasil diperbarui!'
    ]);
}
}