<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GroinAiService
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.groin_ai.url', 'http://127.0.0.1:8001'), '/');
        $this->timeout = (int) config('services.groin_ai.timeout', 30);
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function healthDetails(): array
    {
        try {
            $res = Http::timeout(3)->get("{$this->baseUrl}/api/health");

            if (!$res->successful()) {
                return [
                    'ready' => false,
                    'url' => $this->baseUrl,
                    'model' => null,
                    'error' => "FastAPI merespons dengan status HTTP {$res->status()}.",
                ];
            }

            return [
                'ready' => (bool) $res->json('ready'),
                'url' => $this->baseUrl,
                'model' => $res->json('model'),
                'error' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'ready' => false,
                'url' => $this->baseUrl,
                'model' => null,
                'error' => 'FastAPI belum aktif atau tidak terjangkau.',
            ];
        }
    }

    public function isHealthy(): bool
    {
        return (bool) ($this->healthDetails()['ready'] ?? false);
    }

    public function analyze(UploadedFile $image, float $conf = 0.25): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->attach('image', file_get_contents($image->getRealPath()), $image->getClientOriginalName())
                ->post("{$this->baseUrl}/api/predict?conf={$conf}");
        } catch (ConnectionException) {
            throw new RuntimeException(
                "Tidak dapat terhubung ke layanan FastAPI ({$this->baseUrl}). Pastikan server FastAPI sedang berjalan."
            );
        }

        if ($response->failed()) {
            $detail = $response->json('detail') ?? 'Layanan AI gagal memproses gambar.';
            throw new RuntimeException((string) $detail);
        }

        return (array) $response->json();
    }
}
