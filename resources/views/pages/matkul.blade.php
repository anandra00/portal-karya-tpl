@extends('layouts.app')

@section('title', 'Kurikulum & Mata Kuliah - TRPL SV IPB')
@section('description', 'Susunan kurikulum 8 semester D4 Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi IPB lengkap dengan kode mata kuliah, teori, praktik, dan total SKS.')

@section('hero')
<x-page-header
    title="Kurikulum & Mata Kuliah"
    subtitle="Susunan mata kuliah per semester lengkap dengan pembagian SKS teori dan praktik."
    code="SEMESTER 01 - 08" />
@endsection

@section('content')
@php
    $semesters = [
        1 => $semester1, 2 => $semester2, 3 => $semester3, 4 => $semester4,
        5 => $semester5, 6 => $semester6, 7 => $semester7, 8 => $semester8,
    ];
    $initialSem = (int) request()->query('sem', 1);
    if ($initialSem < 1 || $initialSem > 8) {
        $initialSem = 1;
    }
    $religionCodes = ['SV1002', 'SV1003', 'SV1004', 'SV1005', 'SV1006', 'SV1106'];

    $grandTotalSks = 0;
    $grandTotalTeori = 0;
    $grandTotalPraktik = 0;
    $semSummary = [];
    foreach ($semesters as $sNum => $rows) {
        $t = 0; $p = 0; $countedReligion = false;
        foreach ($rows as $mk) {
            if (in_array($mk->kode_matkul, $religionCodes, true)) {
                if (!$countedReligion) {
                    $t += (int) $mk->sks_teori;
                    $p += (int) $mk->sks_praktik;
                    $countedReligion = true;
                }
            } else {
                $t += (int) $mk->sks_teori;
                $p += (int) $mk->sks_praktik;
            }
        }
        $semSummary[$sNum] = ['teori' => $t, 'praktik' => $p, 'total' => $t + $p, 'count' => count($rows)];
        $grandTotalTeori += $t;
        $grandTotalPraktik += $p;
        $grandTotalSks += ($t + $p);
    }
@endphp

<div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 md:py-16"
     x-data="{ activeSem: '{{ $initialSem }}' }">

    {{-- Ringkasan Total Kurikulum (Dihitung langsung dari DB) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 border-t border-l border-rule dark:border-night-rule bg-white dark:bg-night-surface mb-10">
        <div class="p-5 border-r border-b border-rule dark:border-night-rule">
            <p class="font-mono text-2xl font-medium text-ink dark:text-night-ink tabular">{{ $grandTotalSks }}</p>
            <p class="text-xs text-ink-muted dark:text-night-muted mt-1">Total SKS terdata</p>
        </div>
        <div class="p-5 border-r border-b border-rule dark:border-night-rule">
            <p class="font-mono text-2xl font-medium text-ink dark:text-night-ink tabular">{{ $grandTotalTeori }}</p>
            <p class="text-xs text-ink-muted dark:text-night-muted mt-1">SKS Teori</p>
        </div>
        <div class="p-5 border-r border-b border-rule dark:border-night-rule">
            <p class="font-mono text-2xl font-medium text-ipb dark:text-[#8FB0FF] tabular">{{ $grandTotalPraktik }}</p>
            <p class="text-xs text-ink-muted dark:text-night-muted mt-1">SKS Praktik</p>
        </div>
        <div class="p-5 border-r border-b border-rule dark:border-night-rule">
            <p class="font-mono text-2xl font-medium text-ink dark:text-night-ink tabular">
                {{ $grandTotalSks > 0 ? round(($grandTotalPraktik / $grandTotalSks) * 100) : 0 }}%
            </p>
            <p class="text-xs text-ink-muted dark:text-night-muted mt-1">Porsi praktik dari total SKS</p>
        </div>
    </div>

    {{-- Tab Pemilihan Semester --}}
    <div class="flex flex-wrap items-center gap-1.5 mb-8" role="tablist" aria-label="Pilih semester kurikulum">
        @for($s = 1; $s <= 8; $s++)
            <button type="button"
                    role="tab"
                    id="tab-sem-{{ $s }}"
                    aria-controls="panel-sem-{{ $s }}"
                    :aria-selected="(activeSem === '{{ $s }}').toString()"
                    @click="activeSem = '{{ $s }}'"
                    :class="activeSem === '{{ $s }}' ? 'bg-ink text-white border-ink dark:bg-night-ink dark:text-ink dark:border-night-ink border-b-[3px] border-b-sv dark:border-b-sv-dark' : 'bg-white text-ink border-rule hover:border-ink dark:bg-night-surface dark:text-night-ink dark:border-night-rule'"
                    class="px-4 min-h-[44px] text-sm font-mono font-medium border rounded-sm transition-colors tabular">
                S0{{ $s }}
            </button>
        @endfor
        <button type="button"
                role="tab"
                id="tab-sem-all"
                :aria-selected="(activeSem === 'all').toString()"
                @click="activeSem = 'all'"
                :class="activeSem === 'all' ? 'bg-ink text-white border-ink dark:bg-night-ink dark:text-ink dark:border-night-ink' : 'bg-white text-ink-muted border-rule hover:border-ink hover:text-ink dark:bg-night-surface dark:text-night-muted dark:border-night-rule'"
                class="px-4 min-h-[44px] text-sm font-medium border rounded-sm transition-colors">
            Semua Semester
        </button>
    </div>

    {{-- Daftar Tabel Per Semester --}}
    <div class="space-y-10">
        @foreach(range(1, 8) as $sem)
            <section id="panel-sem-{{ $sem }}"
                     role="tabpanel"
                     aria-labelledby="tab-sem-{{ $sem }}"
                     x-show="activeSem === '{{ $sem }}' || activeSem === 'all'"
                     @if($sem !== $initialSem) x-cloak @endif
                     class="bg-white dark:bg-night-surface border border-rule dark:border-night-rule">
                <div class="px-5 sm:px-6 py-4 border-b border-ink dark:border-night-rule flex flex-wrap items-baseline justify-between gap-2 bg-paper/60 dark:bg-night-canvas">
                    <h2 class="font-serif font-bold text-xl text-ink dark:text-night-ink">
                        <span class="font-mono text-sm text-sv dark:text-sv-dark mr-2 tabular">S0{{ $sem }}</span>
                        Semester {{ $sem }}
                    </h2>
                    <span class="font-mono text-xs text-ink-muted dark:text-night-muted tabular">
                        {{ $semSummary[$sem]['count'] }} mata kuliah · {{ $semSummary[$sem]['total'] }} SKS ({{ $semSummary[$sem]['teori'] }}T / {{ $semSummary[$sem]['praktik'] }}P)
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="data-table w-full text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="px-5 sm:px-6 py-3.5 w-32">Kode</th>
                                <th class="px-5 sm:px-6 py-3.5">Mata Kuliah</th>
                                <th class="px-5 sm:px-6 py-3.5 w-36 text-center">Fokus</th>
                                <th class="px-5 sm:px-6 py-3.5 w-36 text-right">SKS (T-P)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($semesters[$sem] as $mk)
                                @php
                                    $t = (int) $mk->sks_teori;
                                    $p = (int) $mk->sks_praktik;
                                    $tot = $t + $p;
                                    $ratio = $tot > 0 ? ($p / $tot) : 0;
                                    $fokus = $ratio >= 0.6 ? 'Praktik dominan' : ($ratio >= 0.4 ? 'Seimbang' : 'Teori dominan');
                                    $isReligion = in_array($mk->kode_matkul, $religionCodes, true);
                                @endphp
                                <tr class="hover:bg-paper/60 dark:hover:bg-night-canvas/60">
                                    <td class="px-5 sm:px-6 py-3.5 font-mono text-sm text-ipb dark:text-[#8FB0FF] whitespace-nowrap tabular">{{ $mk->kode_matkul }}</td>
                                    <td class="px-5 sm:px-6 py-3.5 text-sm text-ink dark:text-night-ink font-medium">
                                        {{ $mk->nama_matkul }}
                                        @if($isReligion)
                                            <span class="ml-2 inline-block px-2 py-0.5 text-[11px] font-mono bg-[#FEF3C7] text-[#92400E] dark:bg-[#3B2A12] dark:text-[#FCD34D] rounded-sm">Pilih salah satu</span>
                                        @endif
                                    </td>
                                    <td class="px-5 sm:px-6 py-3.5 text-center text-xs text-ink-muted dark:text-night-muted whitespace-nowrap">
                                        {{ $fokus }}
                                    </td>
                                    <td class="px-5 sm:px-6 py-3.5 text-right font-mono text-sm text-ink dark:text-night-ink whitespace-nowrap tabular">
                                        <strong>{{ $tot }}</strong> <span class="text-ink-muted dark:text-night-muted">({{ $t }}-{{ $p }})</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-ink-muted dark:text-night-muted">
                                        Belum ada mata kuliah pada Semester {{ $sem }}.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($semesters[$sem]) > 0)
                            <tfoot>
                                <tr class="bg-paper/70 dark:bg-night-canvas font-medium">
                                    <td colspan="3" class="px-5 sm:px-6 py-3.5 text-sm text-ink dark:text-night-ink border-b-0">
                                        Total SKS Semester {{ $sem }}
                                        @if($sem === 1)
                                            <span class="text-xs font-normal text-ink-muted dark:text-night-muted ml-1">(mata kuliah agama dihitung satu kali)</span>
                                        @endif
                                    </td>
                                    <td class="px-5 sm:px-6 py-3.5 text-right font-mono text-sm text-ink dark:text-night-ink border-b-0 tabular">
                                        {{ $semSummary[$sem]['total'] }} ({{ $semSummary[$sem]['teori'] }}-{{ $semSummary[$sem]['praktik'] }})
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </section>
        @endforeach
    </div>

    <div class="mt-8 text-xs text-ink-muted dark:text-night-muted leading-relaxed">
        Catatan: Data mata kuliah ditarik langsung dari katalog database aplikasi. Untuk pengesahan RPS terbaru atau perubahan kurikulum, silakan hubungi bagian akademik atau lihat halaman <a href="{{ route('dokumen') }}" class="text-ipb dark:text-[#8FB0FF] underline underline-offset-4">Dokumen</a>.
    </div>
</div>
@endsection
