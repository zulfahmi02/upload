<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('pages.settings', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar di sistem',
        ]);

        $user->update($validated);

        return redirect()->route('settings.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    public function updateCompany(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_location' => 'nullable|string|max:255',
        ], [
            'company_name.required' => 'Nama perusahaan wajib diisi',
            'company_name.max' => 'Nama perusahaan maksimal 255 karakter',
            'company_location.max' => 'Lokasi maksimal 255 karakter',
        ]);

        $user->update($validated);

        return redirect()->route('settings.index')
            ->with('success', 'Data perusahaan berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'current_password.required' => 'Password lama wajib diisi',
            'current_password.current_password' => 'Password lama tidak sesuai',
            'password.required' => 'Password baru wajib diisi',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Password berhasil diperbarui!');
    }

    public function toggleTheme(Request $request)
    {
        $user = Auth::user();
        $newTheme = $user->theme === 'dark' ? 'light' : 'dark';

        $user->update(['theme' => $newTheme]);

        return response()->json(['theme' => $newTheme]);
    }
}
