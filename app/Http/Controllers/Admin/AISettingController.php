<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotLog;
use App\Models\Produk;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AISettingController extends Controller
{
    /** Model yang diizinkan (model 1.5 sudah dihentikan Google, jadi tidak dipakai lagi) */
    private const ALLOWED_MODELS = [
        'gemini-2.5-flash',
        'gemini-2.5-flash-lite',
        'gemini-2.5-pro',
    ];

    public function index()
    {
        $logs = ChatbotLog::latest()->paginate(10);

        $apiKey = $this->getApiKey();
        $maskedKey = $apiKey ? substr($apiKey, 0, 6) . str_repeat('•', 20) . substr($apiKey, -4) : null;
        $currentModel = config('services.gemini.model', 'gemini-2.5-flash');

        return view('admin.ai-setting.index', [
            'logs'         => $logs,
            'maskedKey'    => $maskedKey,
            'currentModel' => $currentModel,
            'models'       => self::ALLOWED_MODELS,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'gemini_api_key' => 'nullable|string',
            'gemini_model'   => 'required|string|in:' . implode(',', self::ALLOWED_MODELS),
        ]);

        // Jika kolom key dikosongkan, key lama tetap dipakai
        if ($request->filled('gemini_api_key')) {
            $this->setEnvValue('GEMINI_API_KEY', trim($request->gemini_api_key));
        }
        $this->setEnvValue('GEMINI_MODEL', $request->gemini_model);

        Artisan::call('config:clear');

        return back()->with('success', 'Konfigurasi Gemini AI berhasil diperbarui!');
    }

    public function testChat(Request $request)
    {
        $request->validate([
            'message'     => 'required|string|max:500',
            'model'       => 'nullable|string',
            'guest_name'  => 'required|string|max:100',
            'guest_phone' => 'required|string|max:30',
        ]);

        // ---------- ANTI SPAM ----------
        $ip      = $request->ip();
        $phone   = preg_replace('/\D/', '', $request->guest_phone);
        $idKey   = $ip . ':' . $phone;

        // 1) Jeda minimal 3 detik antar pesan
        $cdKey = "ai-chat:cooldown:{$idKey}";
        if (RateLimiter::tooManyAttempts($cdKey, 1)) {
            return $this->tooMany('Pelan-pelan ya, tunggu ' . RateLimiter::availableIn($cdKey) . ' detik sebelum kirim pesan lagi.', RateLimiter::availableIn($cdKey));
        }

        // 2) Maksimal 5 pesan per menit
        $minKey = "ai-chat:minute:{$idKey}";
        if (RateLimiter::tooManyAttempts($minKey, 5)) {
            return $this->tooMany('Terlalu banyak pesan. Coba lagi dalam ' . RateLimiter::availableIn($minKey) . ' detik.', RateLimiter::availableIn($minKey));
        }

        // 3) Maksimal 30 pesan per jam
        $hourKey = "ai-chat:hour:{$idKey}";
        if (RateLimiter::tooManyAttempts($hourKey, 30)) {
            return $this->tooMany('Batas pesan per jam tercapai. Silakan coba lagi nanti.', RateLimiter::availableIn($hourKey));
        }

        // 4) Tolak pesan yang sama persis dalam 1 menit
        $dupKey = 'ai-chat:dup:' . md5($idKey . '|' . mb_strtolower(trim($request->message)));
        if (Cache::has($dupKey)) {
            return $this->tooMany('Pesan yang sama sudah dikirim barusan. Mohon tunggu jawabannya.', 60);
        }

        RateLimiter::hit($cdKey, 3);
        RateLimiter::hit($minKey, 60);
        RateLimiter::hit($hourKey, 3600);
        Cache::put($dupKey, 1, 60);
        // ---------- END ANTI SPAM ----------

        $apiKey = $this->getApiKey();
        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'error'  => 'API Key Gemini belum diatur. Isi di form lalu klik "Simpan Konfigurasi".',
            ], 400);
        }

        $model = $request->model ?: config('services.gemini.model', 'gemini-2.5-flash');
        $model = str_replace('models/', '', $model);
        if (!in_array($model, self::ALLOWED_MODELS, true)) {
            $model = 'gemini-2.5-flash';
        }

        $productContext = $this->buildProductContext();

        $systemPrompt = "Kamu adalah Customer Service yang ramah untuk Kainova (Tekstil SMK Negeri 2 Karanganyar). "
            . "Jawab dalam Bahasa Indonesia, singkat dan jelas. Nama pengguna: {$request->guest_name}.\n"
            . "Jawab pertanyaan produk HANYA berdasarkan data berikut. Jika tidak ada di data, katakan belum tersedia.\n\n"
            . $productContext;

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

            $http = Http::timeout(40)->withHeaders([
                'Content-Type'   => 'application/json',
                'x-goog-api-key' => $apiKey,
            ]);

            // Di localhost (XAMPP/Laragon) sering error SSL "cURL error 60"
            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post($url, [
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
                'contents' => [
                    [
                        'role'  => 'user',
                        'parts' => [['text' => $request->message]],
                    ],
                ],
            ]);

            if ($response->failed()) {
                $msg = $response->json('error.message') ?? ('HTTP Status ' . $response->status());
                Log::error('Gemini API Error', ['status' => $response->status(), 'message' => $msg, 'model' => $model]);

                return response()->json([
                    'status' => 'error',
                    'error'  => 'Gemini menolak permintaan: ' . $msg,
                ], 502);
            }

            $parts = $response->json('candidates.0.content.parts') ?? [];
            $botReply = collect($parts)->pluck('text')->filter()->implode("\n");

            if ($botReply === '') {
                $reason = $response->json('promptFeedback.blockReason')
                    ?? $response->json('candidates.0.finishReason')
                    ?? 'tidak diketahui';
                $botReply = "Maaf, AI tidak memberikan jawaban (alasan: {$reason}).";
            }

            // Simpan riwayat percakapan
            ChatbotLog::create([
                'guest_name'   => $request->guest_name,
                'guest_phone'  => $request->guest_phone,
                'model_used'   => $model,
                'user_message' => $request->message,
                'bot_response' => $botReply,
            ]);

            return response()->json([
                'status' => 'success',
                'reply'  => $botReply,
            ]);
        } catch (ConnectionException $e) {
            Log::error('Gemini connection failed', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'error'  => 'Tidak bisa terhubung ke server Google. Cek internet / SSL. Detail: ' . $e->getMessage(),
            ], 500);
        } catch (\Throwable $e) {
            Log::error('AI chat failed', ['error' => $e->getMessage(), 'line' => $e->getLine()]);

            return response()->json([
                'status' => 'error',
                'error'  => 'Kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ---------------------------------------------------------------- helpers

    private function tooMany(string $message, int $retryAfter)
    {
        return response()->json([
            'status'      => 'error',
            'error'       => $message,
            'retry_after' => $retryAfter,
        ], 429)->header('Retry-After', $retryAfter);
    }

    private function getApiKey(): ?string
    {
        $key = config('services.gemini.key') ?: env('GEMINI_API_KEY');
        return $key ? trim($key) : null;
    }

    private function buildProductContext(): string
    {
        try {
            $products = Produk::all();
        } catch (\Throwable $e) {
            Log::warning('Gagal membaca tabel produk: ' . $e->getMessage());
            return 'Data produk tidak dapat dibaca saat ini.';
        }

        if ($products->isEmpty()) {
            return 'Saat ini belum ada data produk yang terdaftar di sistem.';
        }

        $lines = ["Daftar katalog produk terbaru kami:"];
        foreach ($products->take(50) as $i => $item) {
            $harga = number_format((float) ($item->harga ?? 0), 0, ',', '.');
            $lines[] = ($i + 1) . ". Nama: " . ($item->nama ?? '-')
                . " | Harga: Rp {$harga}"
                . " | Ukuran: " . ($item->ukuran ?? '-')
                . " | Warna: " . ($item->warna ?? '-')
                . " | Deskripsi: " . ($item->deskripsi ?? '-');
        }

        return implode("\n", $lines);
    }

    private function setEnvValue(string $key, string $value): void
    {
        $path = base_path('.env');
        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);
        $line = $key . '=' . $value;

        if (preg_match('/^' . preg_quote($key, '/') . '=.*$/m', $content)) {
            // callback dipakai agar karakter "$" di value tidak dianggap backreference
            $content = preg_replace_callback('/^' . preg_quote($key, '/') . '=.*$/m', fn () => $line, $content);
        } else {
            $content = rtrim($content) . "\n" . $line . "\n";
        }

        file_put_contents($path, $content);
    }
}