<?php

namespace Modules\Akademik\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Akademik\Models\Berita;

class BeritaUserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $query = Berita::with('user')
            ->orderBy('tanggal_publikasi', 'desc')
            ->orderBy('created_at', 'desc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('isi', 'like', '%' . $search . '%');
            });
        }

        $berita = $query->paginate(8)->withQueryString();

        return view('pages.berita_list', compact('berita', 'search'));
    }

    public function show($id)
    {
        $berita = Berita::with('user')->findOrFail($id);
        $beritaLain = Berita::where('id', '!=', $berita->id)
            ->orderBy('tanggal_publikasi', 'desc')
            ->limit(3)
            ->get();

        return view('pages.berita', compact('berita', 'beritaLain'));
    }
}
