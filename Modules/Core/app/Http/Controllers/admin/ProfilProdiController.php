<?php

namespace Modules\Core\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Core\Models\ProfilProdi;

class ProfilProdiController extends Controller
{
    public function index()
    {
        $profil = ProfilProdi::first();
        return view('admin.info-prodi.index', compact('profil'));
    }

    public function edit(string $type)
    {
        $profil = ProfilProdi::first();
        if (!$profil) {
            abort(404, 'Data profil program studi belum tersedia.');
        }
        return view('admin.info-prodi.edit', compact('profil', 'type'));
    }

    public function editWithType($kodeProdi, $type)
    {
        $profil = ProfilProdi::where('kode_prodi', $kodeProdi)->first();
        if (!$profil) {
            abort(404, 'Data profil tidak ditemukan.');
        }
        return view('admin.info-prodi.edit', compact('profil', 'type'));
    }

    public function update(Request $request, $kodeProdi)
    {
        $validated = $request->validate([
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'capaian' => 'nullable|string',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm|max:51200',
        ]);

        $profil = ProfilProdi::where('kode_prodi', $kodeProdi)->first();
        if (!$profil) {
            return back()->with('error', 'Data profil tidak ditemukan.');
        }

        if ($request->hasFile('video')) {
            if ($profil->video) {
                Storage::disk('public')->delete('video/' . basename($profil->video));
            }

            $file = $request->file('video');
            $safeExt = $file->extension() === 'webm' ? 'webm' : 'mp4';
            $videoName = time() . '_' . Str::random(10) . '.' . $safeExt;
            $file->storeAs('video', $videoName, 'public');
            $validated['video'] = $videoName;
        }

        $profil->update($validated);
        Cache::forget('profil_prodi');

        return redirect()->route('info-prodi.index')
            ->with('success', 'Profil program studi berhasil diperbarui.');
    }

    public function showUser()
    {
        $profil = Cache::remember('profil_prodi', 3600, function () {
            return ProfilProdi::first();
        });

        $defaultVideoPath = public_path('videos/TEKNOLOGI REKAYASA PERANGKAT LUNAK - Video Profil 2025 (1).mp4');
        $hasDefaultVideo = is_file($defaultVideoPath);

        return view('pages.tentang', compact('profil', 'hasDefaultVideo'));
    }
}
