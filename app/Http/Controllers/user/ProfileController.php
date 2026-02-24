<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show the user's profile.
     */
    public function index()
    {
        $user = Auth::user();

        return view('user.profile', compact('user'));
    }

    /**
     * Update the user's profile info (name, email, phone, alamat).
     */
    public function update(Request $request)
{
    $user = Auth::user();

    $validated = $request->validate([
        'username'     => 'sometimes|string|max:255',
        'email'        => 'sometimes|email|max:255|unique:users,email,' . $user->id,
        'nama_lengkap' => 'sometimes|required|string|max:255',
        'alamat'       => 'nullable|string|max:1000',
    ]);

    $user->update($validated);

    // If the request expects JSON (AJAX)
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui!',
            'user'    => $user,
        ]);
    }

    // Otherwise, normal redirect for form submission
    return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
}

    /**
     * Update the user's avatar/profile picture.
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('avatar')) {

            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Store new avatar
            $path = $request->file('avatar')->store('avatars', 'public');

            $user->avatar = $path;
            $user->save();
        }

        return redirect()
            ->route('user.profile')
            ->with('success', 'Foto profil berhasil diperbarui!');
    }
}
