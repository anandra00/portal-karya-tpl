<?php

namespace Modules\Akademik\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\Akademik\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $matakuliahs = MataKuliah::orderBy('semester')->orderBy('kode_matkul')->get();
        return view('admin.matakuliah.index', compact('matakuliahs'));
    }

    public function create()
    {
        return view('admin.matakuliah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_matkul' => 'required|string|max:30|unique:mata_kuliahs',
            'nama_matkul' => 'required|string|max:255',
            'sks_teori' => 'required|integer|min:0|max:30',
            'sks_praktik' => 'required|integer|min:0|max:30',
            'semester' => 'required|integer|min:1|max:8',
        ]);

        MataKuliah::create($validated);
        Cache::forget('mata_kuliah_user');
        Cache::forget('home_stats');

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);
        return view('admin.matakuliah.edit', compact('matakuliah'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'kode_matkul' => 'required|string|max:30|unique:mata_kuliahs,kode_matkul,' . $id,
            'nama_matkul' => 'required|string|max:255',
            'sks_teori' => 'required|integer|min:0|max:30',
            'sks_praktik' => 'required|integer|min:0|max:30',
            'semester' => 'required|integer|min:1|max:8',
        ]);

        $matakuliah = MataKuliah::findOrFail($id);
        $matakuliah->update($validated);
        Cache::forget('mata_kuliah_user');
        Cache::forget('home_stats');

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $matakuliah = MataKuliah::findOrFail($id);
        $matakuliah->delete();
        Cache::forget('mata_kuliah_user');
        Cache::forget('home_stats');

        return redirect()->route('admin.matakuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }

    public function indexUser()
    {
        $data = Cache::remember('mata_kuliah_user', 3600, function () {
            $matkul = MataKuliah::orderBy('kode_matkul')->get()->groupBy('semester');
            $result = [];
            for ($s = 1; $s <= 8; $s++) {
                $result['semester' . $s] = $matkul->get($s, collect());
            }
            return $result;
        });

        return view('pages.matkul', $data);
    }
}
