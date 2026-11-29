<?php

namespace App\Http\Controllers;

use App\Models\Ukm;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilUkmController extends Controller
{
    private function currentUkm(): ?Ukm
    {
        return Ukm::where('admin_id', Auth::id())->first();
    }

    public function show()
    {
        $ukm = $this->currentUkm();
        $totalAset = $ukm ? Alat::where('ukm_id', $ukm->id)->count() : 0;
        return view('admin_ukm.profil_ukm', compact('ukm', 'totalAset'));
    }

    public function edit($id = null)
    {
        $ukm = $id
            ? Ukm::where('admin_id', Auth::id())->findOrFail($id)
            : $this->currentUkm();
        return view('admin_ukm.edit_profile', compact('ukm'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_ukm'    => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'lokasi'      => 'required|string|max:255',
            'logo'        => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'foto_sampul' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $ukm = $this->currentUkm();
        if (!$ukm) {
            abort(403, 'Profil UKM tidak ditemukan untuk akun ini.');
        }

        if ($request->hasFile('logo')) {
            if ($ukm->logo && Storage::disk('public')->exists($ukm->logo)) {
                Storage::disk('public')->delete($ukm->logo);
            }
            $ukm->logo = $request->file('logo')->store('ukm/logo', 'public');
        }

        if ($request->hasFile('foto_sampul')) {
            if ($ukm->foto_sampul && Storage::disk('public')->exists($ukm->foto_sampul)) {
                Storage::disk('public')->delete($ukm->foto_sampul);
            }
            $ukm->foto_sampul = $request->file('foto_sampul')->store('ukm/sampul', 'public');
        }

        // Diubah dari $ukm->nama menjadi $ukm->nama_ukm agar sesuai dengan kolom database
        $ukm->nama_ukm = $request->nama_ukm;
        $ukm->lokasi = $request->lokasi;
        $ukm->deskripsi = $request->deskripsi;
        $ukm->save();

        return redirect()->route('profil_ukm')->with('success', 'Profil UKM berhasil diperbarui!');
    }
}