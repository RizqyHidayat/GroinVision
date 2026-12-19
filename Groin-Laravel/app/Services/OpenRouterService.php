<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class OpenRouterService
{
    private ?string $apiKey;
    private string $model;
    private string $baseUrl;
    private int $timeout;
    private string $siteUrl;
    private string $appName;

    public function __construct()
    {
        $apiKey = trim((string) config('services.openrouter.api_key', ''));
        $this->apiKey = $apiKey !== '' ? $apiKey : null;
        $this->model = trim((string) config('services.openrouter.model', 'openai/gpt-4o-mini')) ?: 'openai/gpt-4o-mini';
        $this->baseUrl = rtrim((string) config('services.openrouter.base_url', 'https://openrouter.ai/api/v1'), '/');
        $this->timeout = (int) config('services.openrouter.timeout', 45);
        $this->siteUrl = (string) config('services.openrouter.site_url', 'http://localhost');
        $this->appName = (string) config('services.openrouter.app_name', 'Groin AI Inspector');
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== null;
    }

    public function status(): array
    {
        return [
            'configured' => $this->isConfigured(),
            'model' => $this->model,
            'base_url' => $this->baseUrl,
        ];
    }

    /**
     * Generate engineering insight based on YOLOv11 detection output.
     */
    public function generateInsight(array $yoloResult, ?string $notes = null): array
    {
        if (!$this->isConfigured()) {
            return [
                'available' => false,
                'reason' => 'missing_api_key',
                'model' => $this->model,
                'message' => 'OPENROUTER_API_KEY belum dikonfigurasi di file .env. Tambahkan API key dan OPENROUTER_MODEL untuk mengaktifkan insight AI.',
                'structured' => null,
                'raw_text' => null,
            ];
        }

        $messages = $this->buildMessages($yoloResult, $notes);

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Authorization' => "Bearer {$this->apiKey}",
                    'HTTP-Referer' => $this->siteUrl,
                    'X-Title' => $this->appName,
                    'Content-Type' => 'application/json',
                ])
                ->post("{$this->baseUrl}/chat/completions", [
                    'model' => $this->model,
                    'temperature' => 0.3,
                    'messages' => $messages,
                ]);
        } catch (ConnectionException) {
            return [
                'available' => false,
                'reason' => 'connection_error',
                'model' => $this->model,
                'message' => 'Gagal terhubung ke OpenRouter API. Periksa koneksi internet Anda.',
                'structured' => null,
                'raw_text' => null,
            ];
        }

        if ($response->failed()) {
            $errorMsg = $response->json('error.message')
                ?? $response->json('message')
                ?? "OpenRouter API mengembalikan status HTTP {$response->status()}.";

            return [
                'available' => false,
                'reason' => 'api_error',
                'model' => $this->model,
                'message' => (string) $errorMsg,
                'structured' => null,
                'raw_text' => null,
            ];
        }

        $content = (string) ($response->json('choices.0.message.content') ?? '');
        $structured = $this->parseStructuredContent($content);

        return [
            'available' => true,
            'reason' => null,
            'model' => (string) ($response->json('model') ?? $this->model),
            'message' => null,
            'structured' => $structured,
            'raw_text' => trim($content),
            'usage' => $response->json('usage'),
        ];
    }

    private function buildMessages(array $yoloResult, ?string $notes): array
    {
        $summary = $yoloResult['summary'] ?? [];
        $detections = $yoloResult['detections'] ?? [];
        $width = (int) ($yoloResult['width'] ?? 0);
        $height = (int) ($yoloResult['height'] ?? 0);

        $formattedDetections = array_map(function (array $det) use ($width, $height) {
            $xyxy = $det['xyxy'] ?? [0, 0, 0, 0];
            $areaPct = null;
            if ($width > 0 && $height > 0 && count($xyxy) === 4) {
                $boxArea = max(0, ($xyxy[2] - $xyxy[0])) * max(0, ($xyxy[3] - $xyxy[1]));
                $areaPct = round(($boxArea / ($width * $height)) * 100, 2);
            }

            return [
                'class_name' => $det['class_name'] ?? 'unknown',
                'confidence' => $det['confidence'] ?? 0,
                'bbox_xyxy' => $xyxy,
                'area_percent' => $areaPct,
            ];
        }, $detections);

        $payload = [
            'image_dimensions' => ['width' => $width, 'height' => $height],
            'inference_ms' => $yoloResult['inference_ms'] ?? null,
            'summary' => [
                'status' => $summary['status'] ?? 'TIDAK TERDETEKSI',
                'total_detections' => $summary['total_detections'] ?? count($detections),
                'rusak' => $summary['rusak'] ?? 0,
                'tidak_rusak' => $summary['tidak_rusak'] ?? 0,
            ],
            'detections' => $formattedDetections,
            'inspector_notes' => $notes ? trim($notes) : null,
        ];

        $systemPrompt = <<<'PROMPT'
Anda adalah asisten ahli teknik pantai (coastal engineering) yang menganalisis hasil inspeksi struktur groin/krib pantai dari model visi komputer YOLOv11s.
Berikan insight teknis yang ringkas, akurat, berbasis data deteksi yang diberikan (jangan mengarang deteksi yang tidak ada), dan praktis dalam bahasa Indonesia.

Keluarkan jawaban dalam format JSON valid tanpa markdown fence (atau JSON murni) dengan struktur persis berikut:
{
  "prioritas": "TINGGI" | "SEDANG" | "RENDAH" | "PEMANTAUAN",
  "ringkasan_kondisi": "1-2 kalimat ringkas tentang kondisi groin berdasarkan jumlah objek rusak/tidak rusak dan tingkat kepercayaan model.",
  "analisis_risiko": "2-3 kalimat mengenai potensi dampak hidrodinamik/abrasi atau kestabilan struktur jika kerusakan dibiarkan (atau kondisi keandalan jika baik/tidak terdeteksi).",
  "rekomendasi_tindakan": [
    "Langkah tindakan konkret 1",
    "Langkah tindakan konkret 2",
    "Langkah tindakan konkret 3"
  ]
}
PROMPT;

        $userPrompt = "Berikut data hasil deteksi YOLOv11s untuk citra struktur groin:\n"
            . json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt],
        ];
    }

    private function parseStructuredContent(string $content): ?array
    {
        $trimmed = trim($content);
        if ($trimmed === '') {
            return null;
        }

        // Strip markdown code fences if the LLM wrapped the JSON response.
        if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/s', $trimmed, $matches)) {
            $trimmed = $matches[1];
        } elseif (preg_match('/(\{.*\})/s', $trimmed, $matches)) {
            $trimmed = $matches[1];
        }

        $decoded = json_decode($trimmed, true);
        if (!is_array($decoded)) {
            return null;
        }

        if (!isset($decoded['ringkasan_kondisi']) && !isset($decoded['rekomendasi_tindakan'])) {
            return null;
        }

        return [
            'prioritas' => strtoupper((string) ($decoded['prioritas'] ?? 'PEMANTAUAN')),
            'ringkasan_kondisi' => (string) ($decoded['ringkasan_kondisi'] ?? ''),
            'analisis_risiko' => (string) ($decoded['analisis_risiko'] ?? ''),
            'rekomendasi_tindakan' => array_values(array_filter(
                is_array($decoded['rekomendasi_tindakan'] ?? null) ? $decoded['rekomendasi_tindakan'] : [],
                fn ($item) => is_string($item) && trim($item) !== ''
            )),
        ];
    }
}
