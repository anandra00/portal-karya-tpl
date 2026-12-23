# Panduan Kesiapan Produksi Resmi Portal TRPL SV IPB

Dokumen ini merangkum langkah infrastruktur eksternal yang tidak dapat dilakukan hanya dari kode repository:

## 1. Domain Resmi IPB (INFRA-01)
1. Ajukan subdomain resmi ke DSITD/STI IPB (contoh: `trpl.sv.ipb.ac.id`).
2. Tambahkan DNS record (`CNAME` ke `cname.vercel-dns.com` atau sesuai instruksi dashboard Vercel).
3. Daftarkan domain di project Vercel:
   ```bash
   vercel domains add trpl.sv.ipb.ac.id
   ```
4. Perbarui `APP_URL=https://trpl.sv.ipb.ac.id` pada Vercel Production Environment Variables.

## 2. Database Persisten & Server-Side Session (SEC-03)
Saat ini deployment berjalan dalam mode staging/demo menggunakan SQLite `/tmp` (ephemeral) dan `SESSION_DRIVER=cookie`.
Untuk produksi permanen, buat database eksternal (MySQL atau PostgreSQL seperti Neon/Supabase/PlanetScale), lalu tambahkan di Vercel Environment Variables:
```env
DB_CONNECTION=pgsql
DB_URL=postgres://USER:PASSWORD@HOST:5432/DATABASE?sslmode=require
SESSION_DRIVER=database
CACHE_STORE=database
```
Jalankan migrasi sekali dari mesin lokal/CI:
```bash
php artisan migrate --force
php artisan db:seed --class=ProdiSeeder --force
```

## 3. Object Storage Persisten untuk Upload Karya & Dokumen (INFRA-03 & FUNC-01)
Siapkan bucket S3, Cloudflare R2, atau Supabase Storage, lalu tambahkan di Vercel Environment Variables:
```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=auto
AWS_BUCKET=portal-trpl-uploads
AWS_ENDPOINT=https://<account-id>.r2.cloudflarestorage.com
AWS_USE_PATH_STYLE_ENDPOINT=false
```
Setelah kredensial aktif, ubah penyimpanan file karya/dokumen dari disk `public` ke disk `s3` (atau disk default `config('filesystems.default')`).

## 4. Analitik Ramah Privasi (ANL-01)
Pilih salah satu layanan analitik ringan dan patuh privasi (Plausible, Umami, atau GA4 dengan persetujuan cookie), tambahkan script ke `resources/views/layouts/app.blade.php` dengan nonce CSP, dan daftarkan domain skrip pada `script-src` / `connect-src` di `app/Http/Middleware/SecurityHeaders.php`. Perbarui juga halaman `/kebijakan-privasi`.

## 5. Konten Akademik Asli (CONT-01)
- Unggah karya mahasiswa asli lewat panel admin atau `/unggah-karya` (data dummy berjudul `Karya Contoh ...` otomatis disembunyikan dari publik tetapi tetap tersedia di admin).
- Tambahkan berkas resmi PDF/DOCX (`DOC-01` s.d. `DOC-04`) untuk halaman `/dokumen`.
- Tambahkan jadwal kegiatan semester aktif untuk `/agenda`.
- Tambahkan kolom email `@apps.ipb.ac.id`, NIP, dan tautan Google Scholar/SINTA pada tabel `dosens` bila data resmi sudah diserahkan prodi.
