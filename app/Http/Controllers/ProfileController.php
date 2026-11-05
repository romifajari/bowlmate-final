<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Halaman profil sesuai role
    // URL: GET /profil dan GET /profile
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['role', 'outlet']);

        $view = ($user->isStaff() && view()->exists('staff.profil')) ? 'staff.profil' : 'customer.profil';

        return view($view, ['user' => $user]);
    }

    // Simpan nama, email, telepon, dan foto profil
    // URL: PUT/PATCH /profil dan PUT/PATCH /profile
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->boolean('remove_photo') && $user->photo) {
            Storage::disk('public')->delete($user->photo);
            $user->photo = null;
        }

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('photo')->store('avatars', 'public');
        }

        $user->save();

        return redirect()->route('profile.edit')->with('status', 'profile-updated');
    }

    // Hapus akun pelanggan
    // URL: DELETE /profile
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isStaff()) {
            return back()->with('error', 'Akun pengelola tidak bisa dihapus sendiri. Hubungi admin.');
        }

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        Auth::logout();

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
