# Akun Seeder Lokal (Hanya untuk Pengembangan)

Demi keamanan, kata sandi default tidak disimpan secara terbuka di dokumen ini.

Atur variabel lingkungan `SEED_DEFAULT_PASSWORD` di file `.env` lokal sebelum menjalankan seeder:

```env
SEED_DEFAULT_PASSWORD=ganti-dengan-sandi-kuat-lokal
```

Lalu jalankan:

```bash
php artisan migrate:fresh --seed
```

Daftar email akun yang dibuat oleh `database/seeders/UserSeeder.php`:
- `superadmin@gmail.com` (`superadmin`)
- `admin@tpl.svipb.ac.id` (`admin`)
- `mahasiswa@apps.ipb.ac.id` (`user`, diizinkan unggah karya)
- `user@gmail.com` (`user`, dibatasi dari unggah karya)

Jangan pernah menggunakan akun atau kata sandi default di lingkungan staging maupun produksi.
