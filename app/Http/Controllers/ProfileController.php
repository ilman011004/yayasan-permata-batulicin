<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Participant;

class ProfileController extends Controller
{
    /* =========================
       HALAMAN PROFILE
    ========================= */
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        $pendaftaran = Participant::with('agenda')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('profile.index', compact('user', 'pendaftaran'));
    }

    /* =========================
       UPDATE PROFILE
    ========================= */
    public function update(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = User::findOrFail(Auth::id());

        // Update nama
        $user->name = $request->name;

        // Jika upload foto baru
        if ($request->hasFile('photo')) {

            // Hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Simpan foto baru
            $path = $request->file('photo')->store('profile', 'public');
            $user->photo = $path;
        }

        $user->save();

        return redirect()
            ->route('profile.user')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
