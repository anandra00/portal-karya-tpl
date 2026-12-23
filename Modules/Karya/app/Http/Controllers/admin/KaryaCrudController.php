<?php

namespace Modules\Karya\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Modules\Karya\Http\Requests\StoreKaryaRequest;
use Modules\Karya\Http\Requests\UpdateKaryaRequest;
use Modules\Karya\Models\Karya;
use Modules\Karya\Models\Kategori;

class KaryaCrudController extends Controller
{
    public function karyaUser(Request $request)
    {
        $query = Karya::where('status_validasi', 'accepted')
            ->where('judul', 'not like', 'Karya Contoh%')
            ->with('reviews');

        $search = trim((string) ($request->input('search') ?? $request->input('judul') ?? ''));
        $kategori = trim((string) $request->input('kategori', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('tim_pembuat', 'like', '%' . $search . '%')
                    ->orWhere('kategori', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        if ($kategori !== '' && $kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        $karya = $query->orderBy('created_at', 'desc')->paginate(9)->withQueryString();
        $categories = Kategori::orderBy('name')->get();

        return view('pages.karya', compact('karya', 'categories', 'search', 'kategori'));
    }

    public function userShow(string $id)
    {
        $karya = Karya::with('reviews.user')->findOrFail($id);

        if ($karya->status_validasi !== 'accepted' || str_starts_with($karya->judul, 'Karya Contoh')) {
            return redirect()->route('karya.public')
                ->with('error', 'Karya ini belum disetujui atau tidak tersedia.');
        }

        $review = $karya->reviews;
        $safeExternalUrl = ImageUploader::safeHttpUrl($karya->link_pengumpulan);

        return view('pages.detailkarya', compact('karya', 'review', 'safeExternalUrl'));
    }

    public function index()
    {
        $karyas = Karya::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        $trashed = Karya::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        $categories = Kategori::orderBy('name')->get();

        return view('admin.karya.lihatkarya', compact('karyas', 'trashed', 'categories'));
    }

    public function create()
    {
        $categories = Kategori::orderBy('name')->get();
        return view('admin.karya.create', compact('categories'));
    }

    public function store(StoreKaryaRequest $request)
    {
        $role = Auth::user()->role;
        $validated = $request->validated();

        $gambarPath = null;
        if ($request->hasFile('preview_karya')) {
            $gambarPath = ImageUploader::store($request->file('preview_karya'), 'karya');
        }

        $filePath = null;
        if ($request->hasFile('file_karya')) {
            $filePath = $request->file('file_karya')->store('karya_files', 'public');
        }

        Karya::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'kategori' => $validated['kategori'],
            'tahun' => $validated['tahun'],
            'preview_karya' => $gambarPath,
            'file_karya' => $filePath,
            'tim_pembuat' => $validated['tim_pembuat'],
            'link_pengumpulan' => $validated['link'] ?? null,
            'status_validasi' => 'submission',
            'tanggal_upload' => now(),
        ]);

        Cache::forget('home_stats');

        if (in_array($role, ['admin', 'superadmin'], true)) {
            return redirect()->route('karya.index')
                ->with('success', 'Karya berhasil ditambahkan dan masuk antrean validasi.');
        }

        return redirect()->route('unggah')
            ->with('success', 'Karya berhasil diajukan dan sedang menunggu validasi admin.');
    }

    public function show(string $id)
    {
        $karya = Karya::with(['user', 'reviews.user'])->findOrFail($id);
        return view('admin.karya.show', compact('karya'));
    }

    public function update(UpdateKaryaRequest $request, string $id)
    {
        $karya = Karya::findOrFail($id);
        $validated = $request->validated();

        if ($request->hasFile('preview_karya')) {
            if ($karya->preview_karya) {
                Storage::disk('public')->delete($karya->preview_karya);
            }
            $validated['preview_karya'] = ImageUploader::store($request->file('preview_karya'), 'karya');
        }

        if ($request->hasFile('file_karya')) {
            if ($karya->file_karya) {
                Storage::disk('public')->delete($karya->file_karya);
            }
            $validated['file_karya'] = $request->file('file_karya')->store('karya_files', 'public');
        }

        $karya->update($validated);
        Cache::forget('home_stats');

        return redirect()->route('karya.index')->with('success', 'Karya berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $karya = Karya::findOrFail($id);
        $karya->delete();
        Cache::forget('home_stats');

        return redirect()->route('karya.index')->with('success', 'Karya dipindahkan ke Sampah.');
    }

    public function restore($id)
    {
        $karya = Karya::onlyTrashed()->findOrFail($id);
        $karya->restore();
        Cache::forget('home_stats');

        return redirect()->route('karya.index')->with('success', 'Karya berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $karya = Karya::onlyTrashed()->findOrFail($id);
        if ($karya->preview_karya) {
            Storage::disk('public')->delete($karya->preview_karya);
        }
        if ($karya->file_karya) {
            Storage::disk('public')->delete($karya->file_karya);
        }
        $karya->forceDelete();
        Cache::forget('home_stats');

        return redirect()->route('karya.index')->with('success', 'Karya dihapus permanen.');
    }

    public function ajuanKarya()
    {
        $karyas = Karya::where('status_validasi', 'submission')->latest()->get();
        return view('admin.karya.ajuankarya', compact('karyas'));
    }

    public function lihatKarya()
    {
        $karyas = Karya::where('status_validasi', 'accepted')->orderBy('created_at', 'desc')->get();
        $trashed = Karya::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        $categories = Kategori::orderBy('name')->get();
        return view('admin.karya.lihatkarya', compact('karyas', 'trashed', 'categories'));
    }
}
