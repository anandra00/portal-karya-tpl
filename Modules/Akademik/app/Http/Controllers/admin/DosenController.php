<?php

namespace Modules\Akademik\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUploader;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Modules\Akademik\Http\Requests\StoreDosenRequest;
use Modules\Akademik\Http\Requests\UpdateDosenRequest;
use Modules\Akademik\Models\Dosen;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('nama', 'asc')->get();
        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(StoreDosenRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('foto')) {
            $validated['foto'] = ImageUploader::store($request->file('foto'), 'dosen');
        }

        Dosen::create($validated);
        Cache::forget('dosen_all');
        Cache::forget('dosen_preview');
        Cache::forget('home_stats');

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $dosen = Dosen::findOrFail($id);
        return view('admin.dosen.show', compact('dosen'));
    }

    public function edit(string $id)
    {
        $dosen = Dosen::findOrFail($id);
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(UpdateDosenRequest $request, string $id)
    {
        $dosen = Dosen::findOrFail($id);
        $validated = $request->validated();

        if ($request->hasFile('foto')) {
            if ($dosen->foto) {
                Storage::disk('public')->delete($dosen->foto);
            }
            $validated['foto'] = ImageUploader::store($request->file('foto'), 'dosen');
        }

        $dosen->update($validated);
        Cache::forget('dosen_all');
        Cache::forget('dosen_preview');
        Cache::forget('home_stats');

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $dosen = Dosen::findOrFail($id);

        if ($dosen->foto) {
            Storage::disk('public')->delete($dosen->foto);
        }

        $dosen->delete();
        Cache::forget('dosen_all');
        Cache::forget('dosen_preview');
        Cache::forget('home_stats');

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
