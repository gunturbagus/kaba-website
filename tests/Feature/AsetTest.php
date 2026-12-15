<?php

namespace Tests\Feature;

use App\Support\Aset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** CSS milik KABA diberi versi dari isinya, agar boleh disimpan lama oleh browser (lihat docker/Caddyfile). */
class AsetTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function beforeRefreshingDatabase(): void
    {
        Storage::fake('public');
    }

    public function test_versi_mengikuti_isi_file(): void
    {
        $nama = 'css/uji-aset-'.uniqid().'.css';
        $file = public_path($nama);

        try {
            file_put_contents($file, 'body{color:red}');
            $pertama = Aset::url($nama);
            $this->assertMatchesRegularExpression('#/'.preg_quote($nama, '#').'\?v=[0-9a-f]{12}$#', $pertama);
            $this->assertSame($pertama, Aset::url('/'.$nama));

            // Isi berubah: versi berubah (diuji lewat salinan dengan isi berbeda, karena versi disimpan per proses).
            $nama2 = str_replace('.css', '-2.css', $nama);
            file_put_contents(public_path($nama2), 'body{color:blue}');
            $this->assertNotSame(
                substr($pertama, strpos($pertama, '?v=')),
                substr(Aset::url($nama2), strpos(Aset::url($nama2), '?v=')),
            );
            @unlink(public_path($nama2));
        } finally {
            @unlink($file);
        }

        $this->assertStringEndsWith('/css/tidak-ada.css', Aset::url('css/tidak-ada.css'));
    }

    public function test_halaman_memuat_css_bervesi(): void
    {
        $this->get('/masuk')
            ->assertOk()
            ->assertSeeInOrder(['css/kaba.css?v=', 'css/auth.css?v='], escape: false);

        $this->actingAs($this->adminDenganMfa())
            ->get('/admin')
            ->assertOk()
            ->assertSee('css/kaba-admin.css?v=', escape: false);
    }
}
