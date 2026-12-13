<?php

namespace App\Services;

use App\Models\Feedback;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Fitur AI: meringkas feedback pelanggan untuk pemilik usaha.
 * Provider dan API key diatur lewat .env (lihat config/kaba.php).
 */
class AiRingkasan
{
    /** @return array{teks: string, jumlah: int} */
    public function ringkasFeedback(int $batas = 100): array
    {
        $feedbacks = Feedback::with('product')->latest()->limit($batas)->get();

        if ($feedbacks->isEmpty()) {
            return ['teks' => 'Belum ada feedback untuk diringkas.', 'jumlah' => 0];
        }

        $daftar = $feedbacks
            ->map(fn (Feedback $f) => "- [{$f->rating}/5] ".($f->product?->nama ?? 'Pelayanan umum').': '.str_replace("\n", ' ', $f->komentar))
            ->implode("\n");

        $prompt = <<<PROMPT
        Kamu membantu pemilik UMKM dessert "KABA Food & Beverage" di Surabaya yang berjualan di stand (rutin setiap Minggu di Tugu Pahlawan).
        Berikut feedback pelanggan (format: [rating/5] produk: komentar):

        {$daftar}

        Buat ringkasan dalam bahasa Indonesia yang sederhana, maksimal 150 kata, dengan format persis:
        Hal yang disukai:
        - ...
        Keluhan utama:
        - ...
        Saran tindakan:
        - ... (2-3 saran konkret)

        Hanya gunakan informasi dari feedback di atas, jangan mengarang. Tanpa format markdown tebal/miring.
        PROMPT;

        return ['teks' => $this->tanya($prompt), 'jumlah' => $feedbacks->count()];
    }

    protected function tanya(string $prompt): string
    {
        $cfg = config('kaba.ai');

        try {
            if (($cfg['provider'] ?? 'gemini') === 'openai') {
                if (empty($cfg['openai_key'])) {
                    throw new RuntimeException('OPENAI_API_KEY belum diisi di file .env.');
                }
                $res = Http::withToken($cfg['openai_key'])
                    ->timeout(60)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => $cfg['openai_model'],
                        'messages' => [['role' => 'user', 'content' => $prompt]],
                    ])
                    ->throw();
                $teks = $res->json('choices.0.message.content');
            } else {
                if (empty($cfg['gemini_key'])) {
                    throw new RuntimeException('GEMINI_API_KEY belum diisi di file .env.');
                }
                $res = Http::withHeaders(['x-goog-api-key' => $cfg['gemini_key']])
                    ->timeout(60)
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$cfg['gemini_model']}:generateContent", [
                        'contents' => [['parts' => [['text' => $prompt]]]],
                    ])
                    ->throw();
                // jawaban bisa terbagi beberapa bagian
                $teks = collect($res->json('candidates.0.content.parts'))->reject(fn (array $p) => $p['thought'] ?? false)->pluck('text')->implode('');
            }
        } catch (RequestException $e) {
            $kode = $e->response?->status();
            throw new RuntimeException("Layanan AI menolak permintaan (HTTP {$kode}). Cek API key, AI_PROVIDER, dan nama model di file .env.", 0, $e);
        }

        if (! is_string($teks) || trim($teks) === '') {
            throw new RuntimeException('Layanan AI tidak mengembalikan jawaban. Coba lagi beberapa saat lagi.');
        }

        return trim($teks);
    }
}
