<?php

namespace Database\Seeders;

use App\Models\BusinessGallery;
use App\Models\BusinessHistory;
use App\Models\BusinessProfile;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\Order;
use App\Models\Product;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Data awal KABA Food & Beverage (dari dokumen wawancara) + data contoh untuk demo.
 * Harga bertanda "contoh" masih perlu dikonfirmasi ke mitra.
 */
class KabaSeeder extends Seeder
{
    public function run(): void
    {
        // Salin foto dari database/seeders/foto ke storage/app/public/kaba
        foreach (glob(database_path('seeders/foto/*.jpg')) as $file) {
            Storage::disk('public')->put('kaba/'.basename($file), file_get_contents($file));
        }

        // ---------- Pengguna ----------
        // Di luar komputer lokal, kata sandi wajib diisi lewat ADMIN_PASSWORD dan DEMO_PASSWORD.
        $sandi = function (string $env, string $bawaan): string {
            $nilai = env($env);
            if ($nilai) {
                return $nilai;
            }
            if (! app()->environment('local', 'testing')) {
                throw new \RuntimeException("Isi {$env} sebelum menjalankan seeder.");
            }

            return $bawaan;
        };
        $sandiAdmin = $sandi('ADMIN_PASSWORD', 'admin123');
        $admin = User::create(['name' => 'Hany Handrijani Listijarini', 'email' => 'admin@kaba.id', 'no_wa' => '081331874470', 'role' => 'admin', 'password' => $sandiAdmin]);
        $budi = User::create(['name' => 'Budi Santoso', 'email' => 'budi@contoh.id', 'no_wa' => '081234560001', 'role' => 'pelanggan', 'password' => $sandi('DEMO_PASSWORD', 'budi123')]);
        $sari = User::create(['name' => 'Sari Wulandari', 'email' => 'sari@contoh.id', 'no_wa' => '081234560002', 'role' => 'pelanggan', 'password' => $sandi('DEMO_PASSWORD', 'sari123')]);
        $andi = User::create(['name' => 'Andi Pratama', 'email' => 'andi@contoh.id', 'no_wa' => '081234560003', 'role' => 'pelanggan', 'password' => $sandi('DEMO_PASSWORD', 'andi123')]);
        $rina = User::create(['name' => 'Rina Kusuma', 'email' => 'rina@contoh.id', 'no_wa' => '081234560004', 'role' => 'pelanggan', 'password' => $sandi('DEMO_PASSWORD', 'rina123')]);
        $pelanggan = [$budi, $sari, $andi, $rina];

        // ---------- Informasi usaha ----------
        BusinessProfile::create([
            'nama_usaha' => 'KABA Food & Beverage',
            'tagline' => 'Puding karamel rumahan, es teh, dan es krim. Setiap Minggu di Tugu Pahlawan.',
            'deskripsi' => 'KABA Food & Beverage adalah UMKM dessert asal Surabaya yang dikelola Hany Handrijani Listijarini dan Rudy Surjadi Atmadjaja. Kami membuat puding karamel dan es teh sendiri di rumah, lalu menjualnya bersama es krim Espessia di stand kami. Setiap Minggu pagi kami buka di area Monumen Tugu Pahlawan, dan sesekali ikut bazar kampus, instansi pemerintah, maupun event lain di Surabaya.',
            'keunggulan' => "Puding karamel dan es teh dibuat sendiri di rumah\nStand rutin setiap Minggu, mudah ditemui\nBisa pesan dulu lewat website, lalu ambil di stand\nTerdaftar resmi dengan NIB sebagai usaha mikro",
            'pemilik' => 'Hany Handrijani Listijarini, Rudy Surjadi Atmadjaja',
            'alamat' => 'Stand rutin: Area Monumen Tugu Pahlawan, Surabaya',
            'kontak_wa' => '+62 813-3187-4470',
            'nib' => '2705240051328',
            'skala' => 'Usaha Mikro',
        ]);

        foreach ([
            ['2022', 'Mulai berjualan', 'Usaha dessert dimulai sebelum memakai nama KABA, berjualan dari bazar ke bazar di Surabaya.'],
            ['2022–2024', 'Produk berganti-ganti', 'Sebelum puding karamel, kami pernah menjual salad buah dan dawet nangka di berbagai bazar.'],
            ['2024', 'Resmi bernama KABA Food & Beverage', 'Usaha berjalan atas nama KABA dan terdaftar dengan Nomor Induk Berusaha (NIB) pada Mei 2024.'],
            ['Kini', 'Rutin di Tugu Pahlawan', 'Stand buka setiap Minggu pukul 07.30–13.30 di Tugu Pahlawan Surabaya, ditambah event tertentu.'],
        ] as $i => [$tahun, $judul, $desk]) {
            BusinessHistory::create(['tahun' => $tahun, 'judul' => $judul, 'deskripsi' => $desk, 'urutan' => $i + 1]);
        }

        foreach ([
            ['stand', 'Stand KABA di Tugu Pahlawan'],
            ['tehklasik', 'Kaba Teh Klasik dan etalase es krim'],
            ['freezer', 'Es krim potong Espessia di freezer'],
            ['stand2', 'Suasana stand hari Minggu'],
            ['stand3', 'Stand lengkap dengan payung'],
        ] as $i => [$foto, $cap]) {
            BusinessGallery::create(['foto_url' => "kaba/{$foto}.jpg", 'caption' => $cap, 'urutan' => $i + 1]);
        }

        // ---------- Produk ----------
        $produk = [];
        foreach ([
            'puding' => ['Puding Karamel', 'Creme caramel buatan rumah KABA: custard lembut yang manis-gurih dengan lapisan karamel di dasar cup.', 8000, 'Puding', 'rumahan', null, true, ['puding', 'stand']], // harga contoh
            'esteh' => ['Es Teh Manis', 'Kaba Teh Klasik, teh racikan sendiri yang disajikan dingin dalam cup.', 5000, 'Minuman', 'rumahan', null, false, ['esteh', 'tehklasik']],
            'espotong' => ['Es Krim Potong Espessia', 'Es krim potong rasa baru dari Espessia (Indofood Ice Cream), produk kerjasama yang dijual di stand KABA.', 6000, 'Es Krim', 'kerjasama', 'Es Teler, Durian Musang King, Cokelat, Neapolitan', false, ['espotong', 'freezer']], // harga contoh
            'contong' => ['Es Krim Contong', 'Es krim contong (ice cone) dengan tiga pilihan rasa.', 5000, 'Es Krim', 'kerjasama', 'Cokelat, Stroberi, Vanila', false, ['contong']],
            'classic' => ['Classic Tea & Ice Cream', 'Perpaduan Kaba Teh Klasik dengan es krim, tersedia di stand.', 10000, 'Minuman', 'rumahan', null, false, ['stand3']], // harga contoh
        ] as $kode => [$nama, $desk, $harga, $kat, $jenis, $varian, $kirim, $fotos]) {
            $p = Product::create(['nama' => $nama, 'deskripsi' => $desk, 'harga' => $harga, 'kategori' => $kat, 'jenis' => $jenis, 'varian' => $varian, 'is_active' => true, 'is_dikirim' => $kirim]);
            foreach ($fotos as $i => $f) {
                $p->photos()->create(['foto_url' => "kaba/{$f}.jpg", 'is_utama' => $i === 0, 'urutan' => $i + 1]);
            }
            $produk[$kode] = $p;
        }

        // ---------- Event ----------
        $rutin = Event::create(['nama' => 'Stand Rutin Minggu', 'lokasi' => 'Area Monumen Tugu Pahlawan, Surabaya', 'jam_mulai' => '07:30', 'jam_selesai' => '13:30', 'is_rutin' => true, 'hari_rutin' => 'minggu', 'keterangan' => 'Jadwal tetap setiap hari Minggu.']);
        $turonggo = Event::create(['nama' => 'Pertunjukan Turonggo Trisno Budoyo', 'lokasi' => 'Area Monumen Tugu Pahlawan, Surabaya', 'tanggal' => '2026-10-11', 'jam_mulai' => '07:00', 'jam_selesai' => '13:30', 'is_rutin' => false, 'keterangan' => 'Stand KABA hadir di sekitar area pertunjukan.']);
        Event::create(['nama' => 'Bazar UMKM Kampus (contoh)', 'lokasi' => 'Surabaya (lokasi menyusul)', 'tanggal' => today()->addDays(18)->toDateString(), 'jam_mulai' => '09:00', 'jam_selesai' => '15:00', 'is_rutin' => false, 'keterangan' => 'Contoh event; ganti sesuai undangan event yang diterima mitra.']);

        // ---------- Langganan ----------
        $minggu = today()->isSunday() ? today()->subWeek() : today()->previous(Carbon::SUNDAY);
        $langgananBudi = Subscription::create(['user_id' => $budi->id, 'event_id' => $rutin->id, 'metode_serah' => 'ambil', 'hari' => 'minggu', 'tanggal_mulai' => $minggu->copy()->subWeeks(3), 'tanggal_akhir' => $minggu->copy()->addWeeks(5), 'status' => 'aktif']);
        $langgananBudi->items()->createMany([['product_id' => $produk['puding']->id, 'qty' => 2], ['product_id' => $produk['esteh']->id, 'qty' => 1]]);
        $langgananSari = Subscription::create(['user_id' => $sari->id, 'metode_serah' => 'kirim', 'alamat_pengiriman' => 'Jl. Contoh Mulyorejo No. 10, Surabaya', 'hari' => 'sabtu', 'tanggal_mulai' => $minggu->copy()->subWeeks(2)->subDay(), 'tanggal_akhir' => $minggu->copy()->addWeeks(4), 'status' => 'dijeda']);
        $langgananSari->items()->create(['product_id' => $produk['puding']->id, 'qty' => 3]);

        // ---------- Pesanan contoh 8 minggu terakhir ----------
        mt_srand(11);
        $pilih = fn (array $a) => $a[mt_rand(0, count($a) - 1)];
        $buat = function (array $data, array $items) use ($produk) {
            $o = Order::create($data);
            foreach ($items as [$kode, $qty, $varian]) {
                $o->items()->create(['product_id' => $produk[$kode]->id, 'qty' => $qty, 'harga_satuan' => $produk[$kode]->harga, 'varian' => $varian]);
            }
            $o->hitungTotal();
        };
        $keranjangAcak = function () use ($pilih) {
            $hasil = [];
            foreach (array_unique([$pilih(['puding', 'puding', 'esteh', 'esteh', 'espotong', 'contong', 'classic']), $pilih(['puding', 'esteh', 'espotong', 'contong'])]) as $k) {
                $var = match ($k) {
                    'espotong' => $pilih(['Es Teler', 'Durian Musang King', 'Cokelat', 'Neapolitan']),
                    'contong' => $pilih(['Cokelat', 'Stroberi', 'Vanila']),
                    default => null,
                };
                $hasil[] = [$k, mt_rand(1, 3), $var];
            }

            return $hasil;
        };

        for ($w = 7; $w >= 0; $w--) {
            $hari = $minggu->copy()->subWeeks($w);
            $jumlah = mt_rand(3, 5);
            for ($k = 0; $k < $jumlah; $k++) {
                $buat([
                    'user_id' => $pilih($pelanggan)->id,
                    'event_id' => ($hari->toDateString() === '2026-10-11' && $k % 2) ? $turonggo->id : $rutin->id,
                    'metode_serah' => 'ambil', 'tanggal_serah' => $hari->toDateString(),
                    'status' => mt_rand(1, 100) <= 8 ? 'dibatalkan' : 'selesai',
                ], $keranjangAcak());
            }
            if ($hari->gte($langgananBudi->tanggal_mulai)) {
                $buat(['user_id' => $budi->id, 'event_id' => $rutin->id, 'subscription_id' => $langgananBudi->id, 'metode_serah' => 'ambil', 'tanggal_serah' => $hari->toDateString(), 'status' => 'selesai', 'catatan' => 'Dibuat otomatis dari langganan'], [['puding', 2, null], ['esteh', 1, null]]);
            }
            if (mt_rand(1, 100) <= 60) {
                $buat([
                    'user_id' => $pilih([$sari, $rina])->id, 'metode_serah' => 'kirim', 'tanggal_serah' => $hari->copy()->subDays(3)->toDateString(),
                    'alamat_pengiriman' => $pilih(['Jl. Contoh Kertajaya No. 5, Surabaya', 'Jl. Contoh Manyar No. 21, Surabaya', 'Jl. Contoh Klampis No. 3, Surabaya']),
                    'catatan_pengiriman' => 'Titik antar: pos satpam', 'status' => 'selesai',
                ], [['puding', mt_rand(2, 5), null]]);
            }
        }

        // Pesanan yang belum diproses
        $mingguDepan = today()->next(Carbon::SUNDAY);
        $buat(['user_id' => $andi->id, 'event_id' => $rutin->id, 'metode_serah' => 'ambil', 'tanggal_serah' => $mingguDepan->toDateString(), 'status' => 'menunggu', 'catatan' => 'Es teh kurang manis'], [['esteh', 2, null], ['espotong', 1, 'Cokelat']]);
        $buat(['user_id' => $rina->id, 'event_id' => $rutin->id, 'metode_serah' => 'ambil', 'tanggal_serah' => $mingguDepan->toDateString(), 'status' => 'dikonfirmasi'], [['puding', 4, null]]);
        $buat(['user_id' => $sari->id, 'metode_serah' => 'kirim', 'tanggal_serah' => today()->addDays(3)->toDateString(), 'alamat_pengiriman' => 'Jl. Contoh Mulyorejo No. 10, Surabaya', 'catatan_pengiriman' => 'Rumah pagar hijau', 'status' => 'menunggu', 'catatan' => 'Untuk arisan'], [['puding', 10, null]]);

        // ---------- Feedback contoh ----------
        foreach ([
            [$budi, 'puding', 5, 'Puding karamelnya lembut, karamelnya tidak terlalu pahit.', true],
            [$sari, null, 4, 'Stand gampang dicari, tapi antrean agak lama jam 9-an.', true],
            [$andi, 'espotong', 5, 'Es potong rasa durian enak, pas buat habis jalan pagi.', true],
            [$rina, 'esteh', 3, 'Es tehnya kemanisan buat saya.', false],
            [$andi, null, 4, 'Pelayanannya ramah, semoga ada QRIS terus.', true],
            [$rina, 'puding', 2, 'Puding saya agak cair waktu diambil siang hari.', true],
        ] as [$u, $kode, $rating, $komentar, $tampil]) {
            Feedback::create(['user_id' => $u->id, 'product_id' => $kode ? $produk[$kode]->id : null, 'rating' => $rating, 'komentar' => $komentar, 'is_visible' => $tampil]);
        }
    }
}
