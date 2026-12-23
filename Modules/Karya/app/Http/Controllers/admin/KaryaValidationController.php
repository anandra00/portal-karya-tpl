<?php

namespace Modules\Karya\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUploader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Karya\Http\Requests\AdminStoreKaryaRequest;
use Modules\Karya\Models\Karya;

class KaryaValidationController extends Controller
{
    public function validation()
    {
        $karyas = Karya::with('user')
            ->where('status_validasi', 'submission')
            ->latest()
            ->get();

        return view('admin.karya.validation.index', compact('karyas'));
    }

    public function validationForm($id)
    {
        $karya = Karya::with(['user'])->findOrFail($id);
        return view('admin.karya.show', compact('karya'));
    }

    public function approve($id)
    {
        $karya = Karya::findOrFail($id);
        $karya->update(['status_validasi' => 'accepted']);
        Cache::forget('home_stats');

        \Modules\Core\Models\ActivityLog::create([
            'type' => 'Validation',
            'action' => 'Karya Diterima',
            'judul_karya' => $karya->judul,
            'deskripsi' => 'Karya ' . $karya->judul . ' telah divalidasi dan diterima.',
            'pembuat' => $karya->tim_pembuat ?? 'Mahasiswa',
            'validasi' => Auth::user()->name ?? 'Admin',
            'status' => 'validated',
            'link' => route('karya.public.show', $karya->id),
        ]);

        $this->sendNotifications($karya);

        return redirect()->route('karya.index')
            ->with('success', 'Karya berhasil disetujui dan dipublikasikan.');
    }

    public function reject($id)
    {
        $karya = Karya::findOrFail($id);
        $karya->update(['status_validasi' => 'rejected']);
        Cache::forget('home_stats');

        \Modules\Core\Models\ActivityLog::create([
            'type' => 'Validation',
            'action' => 'Karya Ditolak',
            'judul_karya' => $karya->judul,
            'deskripsi' => 'Karya ' . $karya->judul . ' telah ditolak.',
            'pembuat' => $karya->tim_pembuat ?? 'Mahasiswa',
            'validasi' => Auth::user()->name ?? 'Admin',
            'status' => 'rejected',
            'link' => route('karya.index'),
        ]);

        $this->sendNotifications($karya);

        return redirect()->route('karya.index')
            ->with('success', 'Karya berhasil ditolak.');
    }

    public function storeAdmin(AdminStoreKaryaRequest $request)
    {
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
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'tim_pembuat' => $validated['tim_pembuat'],
            'tahun' => $validated['tahun'],
            'link_pengumpulan' => $validated['link_pengumpulan'] ?? null,
            'preview_karya' => $gambarPath,
            'file_karya' => $filePath,
            'status_validasi' => 'submission',
            'tanggal_upload' => now(),
        ]);

        Cache::forget('home_stats');

        return redirect()->route('karya.validasi')
            ->with('success', 'Karya berhasil ditambahkan. Silakan lakukan validasi.');
    }

    private function sendNotifications(Karya $karya): void
    {
        try {
            if ($karya->user && $karya->user->email) {
                \Illuminate\Support\Facades\Mail::to($karya->user->email)
                    ->send(new \App\Mail\KaryaStatusMail($karya));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send Karya status email', [
                'karya_id' => $karya->id,
                'error' => $e->getMessage(),
            ]);
        }

        try {
            if ($karya->user) {
                $karya->user->notify(new \Modules\Karya\Notifications\KaryaStatusNotification($karya));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send Karya status notification', [
                'karya_id' => $karya->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
