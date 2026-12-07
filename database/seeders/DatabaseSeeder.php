<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        
        $budi = User::firstOrCreate(
            ['email' => 'budi@mahasiswa.upnvj.ac.id'],
            ['name' => 'Budi', 'phone' => '081111111111', 'password' => 'password']
        );
        $sari = User::firstOrCreate(
            ['email' => 'sari@mahasiswa.upnvj.ac.id'],
            ['name' => 'Sari', 'phone' => '082222222222', 'password' => 'password']
        );
        $andi = User::firstOrCreate(
            ['email' => 'andi@mahasiswa.upnvj.ac.id'],
            ['name' => 'Andi', 'phone' => '083333333333', 'password' => 'password']
        );

        $elektronik = Category::where('name', 'Elektronik')->first()->id;
        $dompet = Category::where('name', 'Dompet/Tas')->first()->id;
        $kunci = Category::where('name', 'Kunci')->first()->id;
        $dokumen = Category::where('name', 'Dokumen/Kartu')->first()->id;
        $pakaian = Category::where('name', 'Pakaian')->first()->id;
        $lainnya = Category::where('name', 'Lainnya')->first()->id;

        $data = [
            [$budi, $elektronik, 'lost', 'Earphone hilang', 'Earphone putih dalam case kecil dengan stiker bintang.', 'Ruang kelas 301', 'active'],
            [$sari, $dompet, 'found', 'Dompet hitam ditemukan', 'Dompet kulit hitam, isi kartu dan uang tunai.', 'Selasar gedung A', 'active'],
            [$andi, $kunci, 'found', 'Kunci motor', 'Kunci motor dengan gantungan beruang.', 'Masjid kampus', 'completed'],
            [$budi, $dokumen, 'lost', 'KTM hilang', 'Kartu mahasiswa atas nama Budi.', 'Perpustakaan', 'active'],
            [$sari, $elektronik, 'lost', 'Charger laptop', 'Charger laptop warna hitam, kabel agak kusut.', 'Laboratorium komputer', 'active'],
            [$andi, $dompet, 'lost', 'Tas selempang biru', 'Tas selempang biru berisi buku catatan.', 'Kantin', 'active'],
            [$budi, $elektronik, 'found', 'Flashdisk 32GB', 'Flashdisk merah, ada gantungan kunci kecil.', 'Ruang kelas 205', 'active'],
            [$sari, $kunci, 'lost', 'Kunci loker', 'Kunci loker nomor 14 dengan tali hijau.', 'Gedung B lantai 2', 'active'],
            [$andi, $pakaian, 'found', 'Jaket almamater UPNVJ', 'Jaket almamater ukuran L tertinggal di kursi.', 'Auditorium Bhinneka Tunggal Ika', 'active'],
            [$budi, $lainnya, 'lost', 'Tumbler stainless hitam', 'Tumbler hitam merek Corkcicle dengan stiker himpunan.', 'Taman kampus', 'active'],
            [$sari, $dokumen, 'found', 'Kartu Flazz BCA', 'Kartu uang elektronik ditemukan di dekat mesin absen.', 'Lobby FIK', 'active'],
            [$andi, $elektronik, 'lost', 'Mouse wireless Logitech', 'Mouse warna abu-abu tanpa dongle USB.', 'Lab Data Science 2', 'active'],
            [$budi, $dompet, 'found', 'Dompet kartu coklat', 'Dompet tipis berisi KTP dan kartu perpustakaan.', 'Mushola FIK', 'active'],
            [$sari, $pakaian, 'lost', 'Cardigan rajut krem', 'Cardigan rajut warna krem tertinggal saat kuliah pagi.', 'Ruang 402 Gedung Dewi Sartika', 'active'],
            [$andi, $lainnya, 'found', 'Payung lipat biru tua', 'Payung lipat otomatis ditemukan di rak payung.', 'Pintu masuk Perpustakaan', 'active'],
            [$budi, $kunci, 'lost', 'Kunci kos gantungan akrilik', 'Kunci kamar kos dengan gantungan akrilik huruf B.', 'Parkiran motor belakang', 'active'],
            [$sari, $elektronik, 'found', 'Powerbank 10000mAh putih', 'Powerbank putih masih terisi penuh di stopkontak.', 'Gazebo FIK', 'active'],
            [$andi, $dokumen, 'lost', 'SIM C dan STNK', 'Dompet plastik kecil berisi SIM C dan STNK motor.', 'Area parkir gedung C', 'active'],
            [$budi, $pakaian, 'found', 'Topi baseball hitam', 'Topi hitam polos ditemukan di bangku lapangan.', 'Lapangan upacara', 'active'],
            [$sari, $lainnya, 'lost', 'Kacamata frame bulat', 'Kacamata minus frame tipis warna emas dalam hardcase.', 'Ruang baca lantai 3', 'active'],
            [$andi, $elektronik, 'found', 'Kabel Type-C putih', 'Kabel charger Type-C panjang 1 meter.', 'Lab Rekayasa Perangkat Lunak', 'active'],
            [$budi, $dompet, 'lost', 'Pouch alat tulis abu-abu', 'Pouch kain berisi pulpen, stabilo, dan kalkulator.', 'Ruang kelas 203', 'active'],
            [$sari, $kunci, 'found', 'Kunci mobil Toyota', 'Kunci mobil dengan remote hitam polos.', 'Pos satpam gerbang utama', 'active'],
            [$andi, $dokumen, 'found', 'Buku catatan kuliah Statistika', 'Buku tulis sampul biru berisi catatan pertemuan 1-10.', 'Kantin belakang', 'active'],
            [$budi, $elektronik, 'lost', 'TWS hitam matte', 'Case TWS hitam tanpa tutup karet di salah satu sisi.', 'Selasar lantai 2 FIK', 'active'],
            [$sari, $pakaian, 'found', 'Sweater hoodie abu-abu', 'Hoodie ukuran M tanpa tali di bagian tudung.', 'Ruang seminar FIK', 'active'],
            [$andi, $lainnya, 'lost', 'Botol minum transparan 1L', 'Botol minum dengan penanda waktu warna biru.', 'Lapangan basket', 'active'],
            [$budi, $dokumen, 'found', 'Kartu akses gedung', 'Kartu akses putih tanpa nama ditemukan di lift.', 'Lift Gedung Ki Hajar Dewantara', 'active'],
            [$sari, $dompet, 'lost', 'Totebag kanvas putih', 'Totebag bergambar ilustrasi kucing berisi binder.', 'Halte depan kampus', 'active'],
            [$andi, $kunci, 'lost', 'Kunci gembok sepeda', 'Kunci kecil warna silver dengan ring biru.', 'Rak parkir sepeda', 'active'],
            [$budi, $elektronik, 'found', 'Adaptor HDMI to Type-C', 'Converter warna silver tertinggal di meja dosen.', 'Ruang kelas 304', 'active'],
            [$sari, $lainnya, 'found', 'Jam tangan digital hitam', 'Jam tangan sport hitam ditemukan di wastafel.', 'Toilet lantai 1 Gedung A', 'active'],
            [$andi, $pakaian, 'lost', 'Kemeja flanel kotak merah', 'Flanel disimpan di tas kertas tertinggal di kursi.', 'Sekretariat BEM', 'active'],
            [$budi, $dompet, 'found', 'Tas kecil kamera', 'Tas hitam kecil berisi kain lap lensa dan baterai.', 'Taman tengah UPNVJ', 'active'],
            [$sari, $dokumen, 'lost', 'Map plastik berisi berkas KRS', 'Map bening berisi cetakan KRS dan transkrip.', 'Bagian Akademik lantai 1', 'active'],
            [$andi, $elektronik, 'lost', 'Stylus pen tablet', 'Stylus putih mirip Apple Pencil dengan ujung agak aus.', 'Ruang desain lantai 4', 'active'],
            [$budi, $kunci, 'found', 'Gantungan kunci + 2 kunci rumah', 'Dua kunci kuningan dengan gantungan boneka kecil.', 'Tangga darurat Gedung B', 'active'],
            [$sari, $lainnya, 'lost', 'Helm half-face hitam doff', 'Helm hitam dengan kaca bening agak tergores.', 'Parkiran motor timur', 'active'],
            [$andi, $dompet, 'found', 'Dompet kain motif batik', 'Dompet koin motif batik berisi uang receh.', 'Koperasi mahasiswa', 'active'],
            [$budi, $pakaian, 'lost', 'Syal rajut abu tua', 'Syal panjang rajut tertinggal setelah acara seminar.', 'Auditorium lantai 2', 'completed'],
        ];

        $reports = [];
        foreach ($data as $index => [$user, $categoryId, $type, $title, $description, $location, $status]) {
            $reports[] = Report::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'title' => $title,
                ],
                [
                    'category_id' => $categoryId,
                    'type' => $type,
                    'description' => $description,
                    'location' => $location,
                    'date' => now()->subDays($index % 15)->toDateString(),
                    'status' => $status,
                ]
            );
        }

        // Budi mengklaim dompet milik laporan Sari, Sari mengklaim kunci motor laporan Andi
        Claim::firstOrCreate(
            ['report_id' => $reports[1]->id, 'user_id' => $budi->id],
            ['evidence' => 'Dompet saya berisi KTP dan kartu ATM atas nama Budi.', 'status' => 'pending']
        );
        Claim::firstOrCreate(
            ['report_id' => $reports[2]->id, 'user_id' => $sari->id],
            ['evidence' => 'Kunci motor Vario dengan gantungan beruang coklat.', 'status' => 'approved']
        );
    }
}