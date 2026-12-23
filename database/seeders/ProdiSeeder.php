<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Core\Models\ProfilProdi;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        ProfilProdi::updateOrCreate(
            ['kode_prodi' => 'TPL01'],
            [
                'nama_prodi' => 'Teknologi Rekayasa Perangkat Lunak',
                'visi' => 'Menjadi program studi terdepan dan unggul di Indonesia dalam melahirkan tenaga profesional bergelar Sarjana Terapan di bidang rekayasa perangkat lunak yang ikut mendorong penerapan teknologi pertanian, kelautan, dan biosains tropika hingga tahun 2030.',
                'misi' => "Pendidikan terapan: Menyelenggarakan kuliah vokasi bermutu untuk mencetak lulusan terampil rekayasa perangkat lunak yang selaras dengan kebutuhan industri serta sektor pertanian secara luas.\nRiset terapan: Mengembangkan penelitian rekayasa perangkat lunak yang mengikuti perkembangan teknologi dan berkontribusi pada pertanian, kelautan, serta biosains tropika.\nPengabdian masyarakat: Menyalurkan hasil pembelajaran dan riset terapan ke masyarakat luas.",
                'deskripsi' => 'Program Studi Sarjana Terapan (D4) Teknologi Rekayasa Perangkat Lunak di Sekolah Vokasi IPB University berfokus pada praktik pengembangan perangkat lunak dari analisis kebutuhan hingga pengujian dan pemeliharaan.',
                'capaian' => 'Lulusan mampu merancang, membangun, menguji, dan mengelola sistem perangkat lunak terapan yang siap digunakan di industri.',
                'tujuan' => 'Menghasilkan lulusan Sarjana Terapan yang kompeten dan adaptif di bidang rekayasa perangkat lunak.',
                'kontak' => 'Email: sv@apps.ipb.ac.id | Telp: (0251) 8348007',
                'alamat' => 'Jl. Raya Pajajaran, Kota Bogor, Jawa Barat 16128',
            ]
        );
    }
}
