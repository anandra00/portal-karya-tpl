<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Akademik\Models\Berita;
use Modules\Akademik\Models\Dosen;
use Modules\Akademik\Models\MataKuliah;
use Modules\Karya\Models\Karya;

class HomeController extends Controller
{
    public function index()
    {
        $karyas = Karya::where('status_validasi', 'accepted')
            ->where('judul', 'not like', 'Karya Contoh%')
            ->with(['reviews.user'])
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        $beritas = Berita::orderBy('tanggal_publikasi', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        $dosensPreview = Cache::remember('dosen_preview', 3600, function () {
            return Dosen::orderBy('nama')->limit(4)->get();
        });

        $stats = Cache::remember('home_stats', 600, function () {
            return [
                'karyas_count' => Karya::where('status_validasi', 'accepted')
                    ->where('judul', 'not like', 'Karya Contoh%')
                    ->count(),
                'dosens_count' => Dosen::count(),
                'matkuls_count' => MataKuliah::count(),
            ];
        });

        $karyas_count = $stats['karyas_count'];
        $dosens_count = $stats['dosens_count'];
        $matkuls_count = $stats['matkuls_count'];

        return view('pages.homepages', compact(
            'karyas',
            'beritas',
            'dosensPreview',
            'karyas_count',
            'dosens_count',
            'matkuls_count'
        ));
    }

    public function dosen()
    {
        $dosens = Cache::remember('dosen_all', 3600, function () {
            return Dosen::orderBy('nama')->get();
        });

        $interests = $dosens
            ->pluck('research_interest')
            ->filter()
            ->flatMap(fn ($str) => array_map('trim', explode(',', $str)))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('pages.dosen', compact('dosens', 'interests'));
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function agenda()
    {
        // Belum ada tabel agendas di skema DB saat ini; data dikosongkan jujur tanpa jadwal karangan.
        $agendas = collect();
        return view('pages.agenda', compact('agendas'));
    }

    public function dokumen()
    {
        // Belum ada tabel dokumens di skema DB saat ini; tidak mengarang tautan berkas palsu.
        $dokumens = collect();
        return view('pages.dokumen', compact('dokumens'));
    }

    public function pendaftaran()
    {
        $totalMatkul = Cache::remember('home_stats', 600, function () {
            return [
                'karyas_count' => Karya::where('status_validasi', 'accepted')->count(),
                'dosens_count' => Dosen::count(),
                'matkuls_count' => MataKuliah::count(),
            ];
        })['matkuls_count'];

        return view('pages.pendaftaran', compact('totalMatkul'));
    }

    public function kontak()
    {
        return view('pages.kontak');
    }

    public function submitKontak(Request $request)
    {
        $validated = $request->validate([
            'nama_pengirim' => ['required', 'string', 'max:80'],
            'email_pengirim' => ['required', 'email', 'max:120'],
            'subjek' => ['required', 'string', 'max:120'],
            'isi_pesan' => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        // Tabel pesan_kontaks belum tersedia di migrasi saat ini.
        // Pesan dicatat ke log aplikasi agar tidak ada data palsu / crash DB.
        Log::info('Pesan kontak masuk dari portal publik', [
            'nama' => $validated['nama_pengirim'],
            'email' => $validated['email_pengirim'],
            'subjek' => $validated['subjek'],
            'panjang_pesan' => mb_strlen($validated['isi_pesan']),
            'waktu' => now()->toDateTimeString(),
        ]);

        return back()->with(
            'success',
            'Pesan Anda sudah diterima dan dicatat. Untuk respons mendesak, hubungi email atau telepon resmi Sekolah Vokasi IPB.'
        );
    }

    public function privasi()
    {
        return view('pages.kebijakan-privasi');
    }

    public function ketentuan()
    {
        return view('pages.syarat-ketentuan');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /profile\nDisallow: /unggah-karya\n\nSitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function sitemap()
    {
        $staticUrls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('tentang'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('matakuliah.user'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('homepage.dosen'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('karya.public'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('berita.user'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('agenda'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => route('dokumen'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('pendaftaran'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('faq'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('kontak'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('privasi'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('ketentuan'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        $karyas = Karya::where('status_validasi', 'accepted')
            ->where('judul', 'not like', 'Karya Contoh%')
            ->select('id', 'updated_at')
            ->orderByDesc('updated_at')
            ->get();

        $beritas = Berita::select('id', 'updated_at', 'tanggal_publikasi')
            ->orderByDesc('tanggal_publikasi')
            ->get();

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($staticUrls as $entry) {
            $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lines[] = "  <url><loc>{$loc}</loc><changefreq>{$entry['changefreq']}</changefreq><priority>{$entry['priority']}</priority></url>";
        }

        foreach ($karyas as $item) {
            $loc = htmlspecialchars(route('karya.public.show', $item->id), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = $item->updated_at ? $item->updated_at->toAtomString() : null;
            $lmTag = $lastmod ? "<lastmod>{$lastmod}</lastmod>" : '';
            $lines[] = "  <url><loc>{$loc}</loc>{$lmTag}<changefreq>monthly</changefreq><priority>0.7</priority></url>";
        }

        foreach ($beritas as $item) {
            $loc = htmlspecialchars(route('berita.show', $item->id), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = $item->updated_at ? $item->updated_at->toAtomString() : null;
            $lmTag = $lastmod ? "<lastmod>{$lastmod}</lastmod>" : '';
            $lines[] = "  <url><loc>{$loc}</loc>{$lmTag}<changefreq>monthly</changefreq><priority>0.7</priority></url>";
        }

        $lines[] = '</urlset>';

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function readAllNotifications()
    {
        if (auth()->check()) {
            auth()->user()->unreadNotifications->markAsRead();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 401);
    }
}
