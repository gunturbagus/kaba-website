<?php

namespace App\Filament\Widgets;

use App\Services\AiRingkasan;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Cache;
use Throwable;

/** Widget dashboard: ringkasan feedback pelanggan oleh AI (Gemini / OpenAI). */
class RingkasanFeedbackAi extends Widget
{
    protected string $view = 'filament.widgets.ringkasan-feedback-ai';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public ?string $hasil = null;

    public ?string $waktu = null;

    public int $jumlah = 0;

    public ?string $error = null;

    public function mount(): void
    {
        $simpan = Cache::get('kaba_ringkasan_ai');
        if ($simpan) {
            [$this->hasil, $this->waktu, $this->jumlah] = [$simpan['teks'], $simpan['waktu'], $simpan['jumlah']];
        }
    }

    public function ringkas(): void
    {
        $this->error = null;

        try {
            $r = app(AiRingkasan::class)->ringkasFeedback();
            $this->hasil = $r['teks'];
            $this->jumlah = $r['jumlah'];
            $this->waktu = now()->locale('id')->translatedFormat('j F Y, H.i');
            Cache::put('kaba_ringkasan_ai', ['teks' => $this->hasil, 'waktu' => $this->waktu, 'jumlah' => $this->jumlah], now()->addDay());
        } catch (Throwable $e) {
            report($e);
            $this->error = $e->getMessage();
        }
    }
}
