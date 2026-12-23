<?php

namespace Modules\Akademik\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Modules\Akademik\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::with('user')->latest()->get();
        $trashed = Berita::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('admin.berita.index', compact('berita', 'trashed'));
    }
    public function indexUser($id)
{
    $berita = Berita::findOrFail($id);
    return view('pages.berita', compact('berita'));
}
    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_publikasi' => 'required|date',
        ]);

        $validated['user_id'] = Auth::user()->id;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($validated);
        \Illuminate\Support\Facades\Cache::forget('home_stats');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $berita = Berita::with('user')->findOrFail($id);
        return view('admin.berita.show', compact('berita'));
    }

    public function edit(string $id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, string $id)
    {
        $berita = Berita::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_publikasi' => 'required|date',
        ]);

        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($validated);
        \Illuminate\Support\Facades\Cache::forget('home_stats');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();
        \Illuminate\Support\Facades\Cache::forget('home_stats');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dipindahkan ke Sampah!');
    }

    // Admin - memulihkan berita terhapus
    public function restore($id)
    {
        $berita = Berita::onlyTrashed()->findOrFail($id);
        $berita->restore();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dipulihkan!');
    }

    // Admin - hapus berita permanen
    public function forceDelete($id)
    {
        $berita = Berita::onlyTrashed()->findOrFail($id);
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->forceDelete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus secara permanen!');
    }
}
