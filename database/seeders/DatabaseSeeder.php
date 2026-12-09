<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $accounts = [
            ['2510514019@mahasiswa.upnvj.ac.id', 'Khairista Akemi Suryana', '081200000019'],
            ['2510514021@mahasiswa.upnvj.ac.id', 'Satrio Radithya Prayata', '081200000021'],
            ['2510514016@mahasiswa.upnvj.ac.id', 'Sadewo Ahza Hasiqghani', '081200000016'],
            ['2510514022@mahasiswa.upnvj.ac.id', 'Narendra Putra Bhaskoro', '081200000022'],
            ['2510514025@mahasiswa.upnvj.ac.id', 'Muhammad Farand Danendra', '081200000025'],
            ['muhammadpanji@upnvj.ac.id', 'Muhammad Panji Muslim, S.Pd., M.Kom', '081300000001'],
            ['nindyirzavika@upnvj.ac.id', 'Nindy Irzavika', '081300000002'],
            ['panjialen@upnvj.ac.id', 'Panji Alen Syahputra', '081300000003'],
            ['2510514001@mahasiswa.upnvj.ac.id', 'Alya Putri Maharani', '081200000001'],
            ['2510514002@mahasiswa.upnvj.ac.id', 'Bagas Pratama Wijaya', '081200000002'],
            ['2510514003@mahasiswa.upnvj.ac.id', 'Citra Dewi Lestari', '081200000003'],
            ['2510514004@mahasiswa.upnvj.ac.id', 'Dimas Anggara Saputra', '081200000004'],
            ['2510514005@mahasiswa.upnvj.ac.id', 'Eka Nurul Hidayah', '081200000005'],
            ['2510514006@mahasiswa.upnvj.ac.id', 'Fajar Ramadhan Putra', '081200000006'],
            ['2510514007@mahasiswa.upnvj.ac.id', 'Gita Permata Sari', '081200000007'],
            ['2510514008@mahasiswa.upnvj.ac.id', 'Hafiz Maulana Akbar', '081200000008'],
            ['2510514009@mahasiswa.upnvj.ac.id', 'Indah Kusuma Wardani', '081200000009'],
            ['2510514010@mahasiswa.upnvj.ac.id', 'Jihan Nabila Azzahra', '081200000010'],
            ['2510514011@mahasiswa.upnvj.ac.id', 'Kevin Aditya Nugroho', '081200000011'],
            ['2510514012@mahasiswa.upnvj.ac.id', 'Larasati Ayu Puspita', '081200000012'],
            ['2510514013@mahasiswa.upnvj.ac.id', 'Maulana Yusuf Hakim', '081200000013'],
            ['2510514014@mahasiswa.upnvj.ac.id', 'Nadia Rahma Salsabila', '081200000014'],
            ['2510514015@mahasiswa.upnvj.ac.id', 'Oki Setiawan Wibowo', '081200000015'],
            ['2510514017@mahasiswa.upnvj.ac.id', 'Putri Amelia Kartika', '081200000017'],
            ['2510514018@mahasiswa.upnvj.ac.id', 'Qory Aulia Syifa', '081200000018'],
            ['2510514020@mahasiswa.upnvj.ac.id', 'Rafi Ahmad Fauzan', '081200000020'],
            ['2510514023@mahasiswa.upnvj.ac.id', 'Salsa Bila Khairunnisa', '081200000023'],
            ['2510514024@mahasiswa.upnvj.ac.id', 'Taufik Hidayatullah', '081200000024'],
            ['2510514026@mahasiswa.upnvj.ac.id', 'Ulya Fatimah Zahra', '081200000026'],
            ['2510514027@mahasiswa.upnvj.ac.id', 'Vino Bastian Kusuma', '081200000027'],
            ['2510514028@mahasiswa.upnvj.ac.id', 'Wulan Suci Rahmawati', '081200000028'],
            ['2510514029@mahasiswa.upnvj.ac.id', 'Xavier Raka Pradipta', '081200000029'],
            ['2510514030@mahasiswa.upnvj.ac.id', 'Yuniar Sekar Kinanti', '081200000030'],
            ['2510514031@mahasiswa.upnvj.ac.id', 'Zaki Firdaus Alamsyah', '081200000031'],
            ['2510514032@mahasiswa.upnvj.ac.id', 'Adinda Melati Putri', '081200000032'],
            ['2510514033@mahasiswa.upnvj.ac.id', 'Bima Sakti Wicaksono', '081200000033'],
            ['2510514034@mahasiswa.upnvj.ac.id', 'Chandra Kirana Dewi', '081200000034'],
            ['2510514035@mahasiswa.upnvj.ac.id', 'Daffa Alif Pratama', '081200000035'],
            ['2510514036@mahasiswa.upnvj.ac.id', 'Elsa Marisa Oktaviani', '081200000036'],
            ['2510514037@mahasiswa.upnvj.ac.id', 'Farhan Rizky Ananda', '081200000037'],
        ];

        $users = [];
        foreach ($accounts as [$email, $name, $phone]) {
            $users[] = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'phone' => $phone,
                    'password' => 'password',
                ]
            );
        }

        $elektronik = Category::where('name', 'Elektronik')->first()->id;
        $dompet = Category::where('name', 'Dompet/Tas')->first()->id;
        $kunci = Category::where('name', 'Kunci')->first()->id;
        $dokumen = Category::where('name', 'Dokumen/Kartu')->first()->id;
        $pakaian = Category::where('name', 'Pakaian')->first()->id;
        $lainnya = Category::where('name', 'Lainnya')->first()->id;

        $sampleImages = [
            $elektronik => 'elektronik.jpg',
            $dompet     => 'dompet.jpg',
            $kunci      => 'kunci.jpg',
            $dokumen    => 'dokumen.jpg',
            $pakaian    => 'pakaian.jpg',
            $lainnya    => 'lainnya.jpg',
        ];

        Storage::disk('public')->makeDirectory('reports');
        foreach ($sampleImages as $filename) {
            $source = database_path('seeders/images/' . $filename);
            $dest = storage_path('app/public/reports/' . $filename);
            if (File::exists($source) && ! File::exists($dest)) {
                File::copy($source, $dest);
            }
        }

        $data = [
            [$elektronik, 'lost', 'Earphone hilang', 'Earphone putih dalam case kecil dengan stiker bintang.', 'Ruang kelas 301', 'active'],
            [$dompet, 'found', 'Dompet hitam ditemukan', 'Dompet kulit hitam, isi kartu dan uang tunai.', 'Selasar gedung A', 'active'],
            [$kunci, 'found', 'Kunci motor', 'Kunci motor dengan gantungan beruang.', 'Masjid kampus', 'completed'],
            [$dokumen, 'lost', 'KTM hilang', 'Kartu mahasiswa UPNVJ yang terjatuh.', 'Perpustakaan', 'active'],
            [$elektronik, 'lost', 'Charger laptop', 'Charger laptop warna hitam, kabel agak kusut.', 'Laboratorium komputer', 'active'],
            [$dompet, 'lost', 'Tas selempang biru', 'Tas selempang biru berisi buku catatan.', 'Kantin', 'active'],
            [$elektronik, 'found', 'Flashdisk 32GB', 'Flashdisk merah, ada gantungan kunci kecil.', 'Ruang kelas 205', 'active'],
            [$kunci, 'lost', 'Kunci loker', 'Kunci loker nomor 14 dengan tali hijau.', 'Gedung B lantai 2', 'active'],
            [$pakaian, 'found', 'Jaket almamater UPNVJ', 'Jaket almamater ukuran L tertinggal di kursi.', 'Auditorium Bhinneka Tunggal Ika', 'active'],
            [$lainnya, 'lost', 'Tumbler stainless hitam', 'Tumbler hitam merek Corkcicle dengan stiker himpunan.', 'Taman kampus', 'active'],
            [$dokumen, 'found', 'Kartu Flazz BCA', 'Kartu uang elektronik ditemukan di dekat mesin absen.', 'Lobby FIK', 'active'],
            [$elektronik, 'lost', 'Mouse wireless Logitech', 'Mouse warna abu-abu tanpa dongle USB.', 'Lab Data Science 2', 'active'],
            [$dompet, 'found', 'Dompet kartu coklat', 'Dompet tipis berisi KTP dan kartu perpustakaan.', 'Mushola FIK', 'active'],
            [$pakaian, 'lost', 'Cardigan rajut krem', 'Cardigan rajut warna krem tertinggal saat kuliah pagi.', 'Ruang 402 Gedung Dewi Sartika', 'active'],
            [$lainnya, 'found', 'Payung lipat biru tua', 'Payung lipat otomatis ditemukan di rak payung.', 'Pintu masuk Perpustakaan', 'active'],
            [$kunci, 'lost', 'Kunci kos gantungan akrilik', 'Kunci kamar kos dengan gantungan akrilik.', 'Parkiran motor belakang', 'active'],
            [$elektronik, 'found', 'Powerbank 10000mAh putih', 'Powerbank putih masih terisi penuh di stopkontak.', 'Gazebo FIK', 'active'],
            [$dokumen, 'lost', 'SIM C dan STNK', 'Dompet plastik kecil berisi SIM C dan STNK motor.', 'Area parkir gedung C', 'active'],
            [$pakaian, 'found', 'Topi baseball hitam', 'Topi hitam polos ditemukan di bangku lapangan.', 'Lapangan upacara', 'active'],
            [$lainnya, 'lost', 'Kacamata frame bulat', 'Kacamata minus frame tipis warna emas dalam hardcase.', 'Ruang baca lantai 3', 'active'],
            [$elektronik, 'found', 'Kabel Type-C putih', 'Kabel charger Type-C panjang 1 meter.', 'Lab Rekayasa Perangkat Lunak', 'active'],
            [$dompet, 'lost', 'Pouch alat tulis abu-abu', 'Pouch kain berisi pulpen, stabilo, dan kalkulator.', 'Ruang kelas 203', 'active'],
            [$kunci, 'found', 'Kunci mobil Toyota', 'Kunci mobil dengan remote hitam polos.', 'Pos satpam gerbang utama', 'active'],
            [$dokumen, 'found', 'Buku catatan kuliah Statistika', 'Buku tulis sampul biru berisi catatan pertemuan 1-10.', 'Kantin belakang', 'active'],
            [$elektronik, 'lost', 'TWS hitam matte', 'Case TWS hitam tanpa tutup karet di salah satu sisi.', 'Selasar lantai 2 FIK', 'active'],
            [$pakaian, 'found', 'Sweater hoodie abu-abu', 'Hoodie ukuran M tanpa tali di bagian tudung.', 'Ruang seminar FIK', 'active'],
            [$lainnya, 'lost', 'Botol minum transparan 1L', 'Botol minum dengan penanda waktu warna biru.', 'Lapangan basket', 'active'],
            [$dokumen, 'found', 'Kartu akses gedung', 'Kartu akses putih tanpa nama ditemukan di lift.', 'Lift Gedung Ki Hajar Dewantara', 'active'],
            [$dompet, 'lost', 'Totebag kanvas putih', 'Totebag bergambar ilustrasi kucing berisi binder.', 'Halte depan kampus', 'active'],
            [$kunci, 'lost', 'Kunci gembok sepeda', 'Kunci kecil warna silver dengan ring biru.', 'Rak parkir sepeda', 'active'],
            [$elektronik, 'found', 'Adaptor HDMI to Type-C', 'Converter warna silver tertinggal di meja dosen.', 'Ruang kelas 304', 'active'],
            [$lainnya, 'found', 'Jam tangan digital hitam', 'Jam tangan sport hitam ditemukan di wastafel.', 'Toilet lantai 1 Gedung A', 'active'],
            [$pakaian, 'lost', 'Kemeja flanel kotak merah', 'Flanel disimpan di tas kertas tertinggal di kursi.', 'Sekretariat BEM', 'active'],
            [$dompet, 'found', 'Tas kecil kamera', 'Tas hitam kecil berisi kain lap lensa dan baterai.', 'Taman tengah UPNVJ', 'active'],
            [$dokumen, 'lost', 'Map plastik berisi berkas KRS', 'Map bening berisi cetakan KRS dan transkrip.', 'Bagian Akademik lantai 1', 'active'],
            [$elektronik, 'lost', 'Stylus pen tablet', 'Stylus putih mirip Apple Pencil dengan ujung agak aus.', 'Ruang desain lantai 4', 'active'],
            [$kunci, 'found', 'Gantungan kunci + 2 kunci rumah', 'Dua kunci kuningan dengan gantungan boneka kecil.', 'Tangga darurat Gedung B', 'active'],
            [$lainnya, 'lost', 'Helm half-face hitam doff', 'Helm hitam dengan kaca bening agak tergores.', 'Parkiran motor timur', 'active'],
            [$dompet, 'found', 'Dompet kain motif batik', 'Dompet koin motif batik berisi uang receh.', 'Koperasi mahasiswa', 'active'],
            [$pakaian, 'lost', 'Syal rajut abu tua', 'Syal panjang rajut tertinggal setelah acara seminar.', 'Auditorium lantai 2', 'completed'],
        ];

        $reports = [];
        foreach ($data as $index => [$categoryId, $type, $title, $description, $location, $status]) {
            $owner = $users[$index % count($users)];
            $reports[] = Report::firstOrCreate(
                [
                    'user_id' => $owner->id,
                    'title' => $title,
                ],
                [
                    'category_id' => $categoryId,
                    'type' => $type,
                    'description' => $description,
                    'location' => $location,
                    'date' => now()->subDays($index % 15)->toDateString(),
		    'estimated_value' => (($index % 10) + 1) * 25000,
                    'image' => isset($sampleImages[$categoryId]) ? 'reports/' . $sampleImages[$categoryId] : null,
                    'status' => $status,
                ]
            );
        }

        // Contoh klaim antar pengguna
        Claim::firstOrCreate(
            ['report_id' => $reports[1]->id, 'user_id' => $users[0]->id],
            ['evidence' => 'Dompet kulit hitam berisi KTP dan kartu ATM atas nama saya.', 'status' => 'pending']
        );
        Claim::firstOrCreate(
            ['report_id' => $reports[2]->id, 'user_id' => $users[1]->id],
            ['evidence' => 'Kunci motor Vario dengan gantungan beruang coklat.', 'status' => 'approved']
        );
    }
}