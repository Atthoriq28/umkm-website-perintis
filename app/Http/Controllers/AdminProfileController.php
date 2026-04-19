<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UmkmProfile;
use Illuminate\Support\Facades\Auth;

class AdminProfileController extends Controller
{
    // Menampilkan halaman form profil
    public function edit()
    {
        // Cari profil milik user yang sedang login. Jika belum ada, buat instansiasi kosong.
        $profile = UmkmProfile::firstOrCreate(
            ['user_id' => Auth::id()],
            ['business_name' => 'Toko Baru', 'whatsapp_number' => '628000000000']
        );

        return view('admin.profile.edit', compact('profile'));
    }

    // Menyimpan data dari form ke database
    public function update(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'address' => 'nullable|string'
        ]);

        $profile = UmkmProfile::where('user_id', Auth::id())->first();
        $profile->update([
            'business_name' => $request->business_name,
            'whatsapp_number' => $request->whatsapp_number,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Profil Toko berhasil diperbarui!');
    }
}