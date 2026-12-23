# DESIGN.md - Portal TRPL Sekolah Vokasi IPB University

## Referensi & Arah Desain
Adaptasi ritme visual **Gojek Indonesia (`gojek.com/id-id`)** ke identitas resmi **Program Studi Teknologi Rekayasa Perangkat Lunak (TRPL), Sekolah Vokasi IPB University**:
- **Karakter:** Berani, tegas, ramah Indonesia, berblok warna kuat (gelap `#101820` -> putih `#FFFFFF` dengan transisi lembaran melengkung -> `#101820`), tanpa *glassmorphism*, tanpa *blob*, tanpa gradasi ungu-biru.
- **Tiga Logo Resmi Transparan (tanpa kotak putih):**
  - Kampus (IPB University): `public/images/logo_IPB3.png` (385x385 RGBA)
  - Fakultas (Sekolah Vokasi): `public/images/logosv.png` (266x390 RGBA)
  - Prodi (TRPL): `public/images/logotpl.png` (243x243 RGBA)

## Token Warna
- `go-dark`: `#101820` (Navbar solid, pita misi, band Karya Mahasiswa, footer)
- `go-slate`: `#182430` (Dasar hero & pita ajakan pendaftaran/kontak)
- `paper` / `light`: `#FFFFFF` (Lembaran konten utama mode terang; `#F5F6F8` permukaan lembut)
- `ink`: `#101820` (Teks utama mode terang), `ink-muted`: `#4A5568`
- `ipb`: `#1E3A8A` (hover `#172D6B`, dasar two-tone `#14275E`, lembut `#EBF0FA`)
- `sv`: `#C41661` (hover `#A1104F`, dasar two-tone `#8D0F46`, lembut `#FCEAF2`, dark `#E34D8C`)
- `ocean`: `#0E5A7A` (dasar two-tone `#093D54`, variasi kartu karya ke-3)
- Mode gelap: `night-canvas` `#0B1117`, `night-surface` `#151F2B`, `night-rule` `#263445`, `night-ink` `#F4F6F9`, `night-muted` `#A4B0C0`

## Tipografi (100% Lokal Vite)
- Display & UI/Body: **Plus Jakarta Sans** (400, 500, 600, 700, 800) - tipografi geometris buatan Indonesia untuk tajuk ExtraBold 800 yang berwibawa dan tubuh teks nyaman dibaca.
- Kode & Angka Tabular: **IBM Plex Mono** (400, 500) - kode mata kuliah, tanggal, dan angka statistik nyata.

## Bentuk & Elevasi
- Tombol aksi utama: `rounded-full` (pill) tinggi minimal `44px`, tanpa panah berulang di setiap tombol.
- Lembaran transisi utama: `rounded-t-[40px] md:rounded-t-[72px]` dari band `#101820` ke `#FFFFFF`.
- Kartu karya two-tone bertingkat: wadah luar warna gelap (`rounded-[24px]`) membungkus panel dalam warna lebih terang (`rounded-[22px]`) menyisakan pita judul bawah.
- Kartu angka portal: blok warna penuh `rounded-[28px]` tanpa bayangan abu-abu generik.
