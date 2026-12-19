<?php

namespace App\Http\Controllers;

use App\Services\GroinAiService;
use App\Services\OpenRouterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class InspectionController extends Controller
{
    private const REPORT_STORAGE_FILE = 'app/inspection_reports.json';

    public function landing(): View
    {
        return view('landing');
    }

    public function scanner(GroinAiService $groinAi, OpenRouterService $openRouter): View
    {
        return view('scanner', [
            'aiHealth' => $groinAi->healthDetails(),
            'llmStatus' => $openRouter->status(),
        ]);
    }

    public function report(): View
    {
        $savedReports = $this->loadStoredReports();
        $reports = !empty($savedReports) ? $savedReports : $this->defaultReports();

        $totalTemuan = count($reports);
        $kritis = count(array_filter($reports, fn ($r) => ($r['keparahan_key'] ?? '') === 'kritis'));
        $sedang = count(array_filter($reports, fn ($r) => ($r['keparahan_key'] ?? '') === 'sedang'));
        $ringan = count(array_filter($reports, fn ($r) => ($r['keparahan_key'] ?? '') === 'ringan'));
        $terselesaikan = count(array_filter($reports, fn ($r) => ($r['status_key'] ?? '') === 'aman'));

        $uniquePantai = array_unique(array_map(fn ($r) => $r['pantai'] ?? 'Tidak Diketahui', $reports));
        $scores = array_filter(array_map(fn ($r) => (float) ($r['skor_num'] ?? 0), $reports));
        $avgScore = !empty($scores) ? round(array_sum($scores) / count($scores), 1) : 94.6;

        $penalty = $totalTemuan > 0 ? (($kritis * 18) + ($sedang * 9) + ($ringan * 3)) / $totalTemuan : 0;
        $ikb = max(35.0, min(98.0, round(100 - $penalty, 1)));

        $summary = [
            'total_groin' => !empty($savedReports) ? $totalTemuan : 32,
            'wilayah' => count($uniquePantai),
            'segmen' => !empty($savedReports) ? ($totalTemuan * 4) : 120,
            'total_temuan' => $totalTemuan,
            'kritis' => $kritis,
            'sedang' => $sedang,
            'ringan' => $ringan,
            'terselesaikan' => $terselesaikan,
            'ikb' => $ikb,
            'akurasi_ai' => $avgScore,
        ];

        $criticalFinding = collect($reports)->firstWhere('keparahan_key', 'kritis') ?? $reports[0];

        return view('report', [
            'summary' => $summary,
            'reports' => $reports,
            'criticalFinding' => $criticalFinding,
            'damageChart' => $this->buildDamageTypeChart($reports),
            'locationChart' => $this->buildLocationChart($reports),
        ]);
    }

    public function health(GroinAiService $groinAi, OpenRouterService $openRouter): JsonResponse
    {
        $fastapi = $groinAi->healthDetails();

        return response()->json([
            'ok' => $fastapi['ready'],
            'fastapi' => $fastapi,
            'openrouter' => $openRouter->status(),
        ]);
    }

    public function analyze(
        Request $request,
        GroinAiService $groinAi,
        OpenRouterService $openRouter
    ): JsonResponse {
        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:12288'],
            'conf' => ['nullable', 'numeric', 'min:0.05', 'max:0.95'],
            'notes' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:120'],
            'groin_id' => ['nullable', 'string', 'max:50'],
        ], [
            'image.required' => 'Silakan pilih file gambar terlebih dahulu.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran maksimal gambar adalah 12 MB.',
        ]);

        $conf = isset($validated['conf']) ? (float) $validated['conf'] : 0.25;
        $notes = $validated['notes'] ?? null;

        try {
            $yoloResult = $groinAi->analyze($request->file('image'), $conf);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 502);
        }

        $llmInsight = $openRouter->generateInsight($yoloResult, $notes);

        $savedReport = $this->storeScanReport(
            $request->file('image'),
            $yoloResult,
            $llmInsight,
            $notes,
            $validated['location'] ?? null,
            $validated['groin_id'] ?? null
        );

        return response()->json([
            'success' => true,
            'yolo' => $yoloResult,
            'llm' => $llmInsight,
            'report_id' => $savedReport['id'] ?? null,
        ]);
    }

    public function insight(Request $request, OpenRouterService $openRouter): JsonResponse
    {
        $validated = $request->validate([
            'yolo' => ['required', 'array'],
            'yolo.summary' => ['required', 'array'],
            'yolo.detections' => ['present', 'array'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $llmInsight = $openRouter->generateInsight(
            $validated['yolo'],
            $validated['notes'] ?? null
        );

        return response()->json([
            'success' => true,
            'llm' => $llmInsight,
        ]);
    }

    /**
     * Menyimpan hasil deteksi dari /scanner ke storage/app/inspection_reports.json
     */
    private function storeScanReport(
        UploadedFile $uploadedFile,
        array $yoloResult,
        mixed $llmInsight,
        ?string $notes = null,
        ?string $location = null,
        ?string $groinId = null
    ): array {
        $existing = $this->loadStoredReports();
        $nextNumber = str_pad((string) (count($existing) + 1), 2, '0', STR_PAD_LEFT);
        $reportId = $groinId ?: ('GR-SCAN-' . $nextNumber);

        $imageUrl = $this->saveReportImage($uploadedFile, $yoloResult, $reportId);

        $detections = is_array($yoloResult['detections'] ?? null) ? $yoloResult['detections'] : [];
        $summary = is_array($yoloResult['summary'] ?? null) ? $yoloResult['summary'] : [];

        $labels = [];
        $confidences = [];
        foreach ($detections as $det) {
            if (!is_array($det)) {
                continue;
            }
            $label = $det['class_name'] ?? $det['label'] ?? $det['name'] ?? $det['class'] ?? null;
            if ($label !== null && $label !== '') {
                $labels[] = (string) $label;
            }
            $rawScore = $det['confidence'] ?? $det['conf'] ?? $det['score'] ?? null;
            if (is_numeric($rawScore)) {
                $scoreVal = (float) $rawScore;
                $confidences[] = $scoreVal <= 1 ? ($scoreVal * 100) : $scoreVal;
            }
        }

        $primaryLabel = !empty($labels) ? $labels[0] : 'Tidak Ada Kerusakan Signifikan';
        $uniqueLabels = array_values(array_unique($labels));
        $jenisKerusakan = !empty($uniqueLabels)
            ? implode(', ', array_slice($uniqueLabels, 0, 2))
            : 'Kondisi Struktur Terpantau Baik';

        $scoreNum = !empty($confidences)
            ? round(max($confidences), 1)
            : (is_numeric($summary['avg_confidence'] ?? null)
                ? round(((float) $summary['avg_confidence'] <= 1 ? (float) $summary['avg_confidence'] * 100 : (float) $summary['avg_confidence']), 1)
                : 90.0);

        // Samakan logika prioritas & rekomendasi dengan halaman AI Scanner
        $remediation = $this->buildRemediationData($yoloResult, $llmInsight);

        $lokasiText = $location ?: ($notes ? Str::limit($notes, 40) : 'Inspeksi Lapangan (Scanner AI)');
        $pantaiName = trim(explode(',', $lokasiText)[0]);

        $record = [
            'id' => $reportId,
            'lokasi' => $lokasiText,
            'pantai' => $pantaiName ?: 'Inspeksi Lapangan',
            'image' => $imageUrl,
            'box_label' => sprintf('%s (%.0f%%)', Str::limit($primaryLabel, 18), $scoreNum),
            'box_color' => $remediation['severity']['color'],
            'jenis' => $jenisKerusakan,
            'kategori' => $this->mapDamageCategory($primaryLabel),
            'keparahan' => $remediation['severity']['label'],
            'keparahan_key' => $remediation['severity']['key'],
            'skor' => number_format($scoreNum, 1) . '%',
            'skor_num' => $scoreNum,
            'tanggal' => now()->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
            'status' => $remediation['severity']['status_label'],
            'status_key' => $remediation['severity']['status_key'],
            'strategi' => $remediation['strategy'],
            'timeline' => $remediation['timeline'],
            'rekomendasi' => $remediation['summary_text'],
            'rekomendasi_steps' => $remediation['steps'],
            'total_detections' => count($detections),
            'rusak_count' => $remediation['rusak_count'],
        ];

        array_unshift($existing, $record);
        $existing = array_slice($existing, 0, 200);

        $path = storage_path(self::REPORT_STORAGE_FILE);
        File::ensureDirectoryExists(dirname($path));
        File::put($path, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $record;
    }

    /**
     * Logika penentuan prioritas & rekomendasi penanganan yang disinkronkan dengan scanner.blade.php
     */
    private function buildRemediationData(array $yoloResult, mixed $llmInsight = null): array
    {
        $detections = is_array($yoloResult['detections'] ?? null) ? $yoloResult['detections'] : [];
        $summary = is_array($yoloResult['summary'] ?? null) ? $yoloResult['summary'] : [];

        $damagedDets = array_values(array_filter($detections, function ($det) {
            if (!is_array($det)) {
                return false;
            }
            $className = strtolower(trim((string) ($det['class_name'] ?? $det['label'] ?? $det['name'] ?? '')));
            return (isset($det['class_id']) && (int) $det['class_id'] === 0) || $className === 'rusak';
        }));

        $rusakCount = isset($summary['rusak']) ? (int) $summary['rusak'] : count($damagedDets);
        $totalCount = isset($summary['total_detections']) ? (int) $summary['total_detections'] : count($detections);
        $baikCount = isset($summary['tidak_rusak']) ? (int) $summary['tidak_rusak'] : max(0, $totalCount - $rusakCount);

        $damageRatioPct = $totalCount > 0 ? round(($rusakCount / $totalCount) * 100) : 0;

        $avgDamagedConf = 0.0;
        if (!empty($damagedDets)) {
            $sumConf = array_reduce($damagedDets, function ($carry, $d) {
                $val = (float) ($d['confidence'] ?? $d['conf'] ?? 0);
                return $carry + ($val <= 1 ? $val * 100 : $val);
            }, 0.0);
            $avgDamagedConf = round($sumConf / count($damagedDets), 1);
        }

        $imgArea = max(1, (float) ($yoloResult['width'] ?? 1) * (float) ($yoloResult['height'] ?? 1));
        $damagedArea = 0.0;
        foreach ($damagedDets as $d) {
            $xyxy = $d['xyxy'] ?? [0, 0, 0, 0];
            if (is_array($xyxy) && count($xyxy) === 4) {
                $damagedArea += max(0, ((float) $xyxy[2] - (float) $xyxy[0]) * ((float) $xyxy[3] - (float) $xyxy[1]));
            }
        }
        $damagedAreaPct = ($damagedArea / $imgArea) * 100;

        if ($totalCount === 0) {
            $severity = [
                'key' => 'ringan',
                'label' => 'Perlu Verifikasi',
                'color' => '#64748b',
                'status_key' => 'pantau',
                'status_label' => 'Pemantauan Rutin',
            ];
            $strategy = 'Pengambilan Ulang / Cek Visual Manual';
            $timeline = 'Saat Survei Berikutnya';
            $steps = [
                'Tidak ditemukan objek groin yang melampaui ambang confidence saat ini.',
                'Coba turunkan batas keyakinan deteksi (0.15–0.20) atau unggah foto dari sudut pandang lebih jelas.',
                'Pastikan struktur groin terlihat utuh dan tidak tertutup buih gelombang atau bayangan gelap.',
            ];
        } elseif ($rusakCount >= 3 || ($rusakCount >= 2 && ($damageRatioPct >= 60 || $damagedAreaPct >= 18))) {
            $severity = [
                'key' => 'kritis',
                'label' => 'Kritis / Berat',
                'color' => '#dc2626',
                'status_key' => 'segera',
                'status_label' => 'Perlu Tindakan Segera',
            ];
            $strategy = 'Rehabilitasi Darurat & Penguatan Inti';
            $timeline = 'Segera (1–14 Hari Kerja)';
            $steps = [
                "Teridentifikasi {$rusakCount} area indikasi kerusakan (rata-rata confidence {$avgDamagedConf}%); segera jadwalkan inspeksi teknis lapangan oleh tim sipil/pantai.",
                'Lakukan penataan ulang (re-positioning) unit batu pelindung (armor/tetrapod) yang bergeser atau terlepas agar kerusakan tidak merembet ke inti struktur.',
                'Perkuat bagian kaki struktur (toe protection) dan isi rongga akibat gerusan (scour) menggunakan lapisan batu pengisi (underlayer/rip-rap) dan geotekstil.',
                'Pasang penanda peringatan keselamatan di sekitar segmen groin yang tidak stabil serta dokumentasikan kondisi sebelum dan sesudah perbaikan.',
            ];
        } elseif ($rusakCount >= 1) {
            $severity = [
                'key' => 'sedang',
                'label' => 'Sedang',
                'color' => '#ea580c',
                'status_key' => 'evaluasi',
                'status_label' => 'Dalam Evaluasi',
            ];
            $strategy = 'Perbaikan Lokal & Stabilisasi Segmen';
            $timeline = 'Jangka Pendek (2–4 Minggu)';
            $steps = [
                "Terdeteksi {$rusakCount} titik indikasi kerusakan dari total {$totalCount} objek terdeteksi; jadwalkan pemeriksaan lanjutan untuk memastikan dimensi kerusakan.",
                'Lakukan perbaikan lokal pada segmen terdampak: penguncian kembali susunan batu/armor yang renggang atau penambalan retak/spalling beton permukaan.',
                'Tambahkan batu pelindung pada celah gerusan ringan agar stabilitas tubuh groin tetap terjaga saat gelombang pasang.',
                'Lakukan pemantauan ulang (re-scan) pasca-perbaikan dan bandingkan progresnya di halaman Report.',
            ];
        } else {
            $severity = [
                'key' => 'ringan',
                'label' => 'Ringan',
                'color' => '#16a34a',
                'status_key' => 'aman',
                'status_label' => 'Aman / Terkendali',
            ];
            $strategy = 'Pemeliharaan Rutin & Monitoring';
            $timeline = 'Inspeksi Berkala (3–6 Bulan)';
            $steps = [
                "Seluruh {$baikCount} objek groin yang terdeteksi berada pada kelas tidak rusak; tidak diperlukan tindakan rehabilitasi darurat saat ini.",
                'Simpan hasil pemindaian sebagai data baseline periode ini untuk pemantauan degradasi jangka panjang.',
                'Jadwalkan pemindaian ulang secara rutin, terutama setelah kejadian gelombang badai atau pasang maksimum.',
            ];
        }

        // Ambil rekomendasi LLM hanya jika layanan LLM benar-benar aktif
        $llmSteps = $this->extractLlmSteps($llmInsight);
        $finalSteps = !empty($llmSteps)
            ? array_values(array_merge($llmSteps, array_slice($steps, 0, 2)))
            : $steps;

        $summaryText = "{$strategy} ({$timeline}) — " . implode(' ', array_slice($finalSteps, 0, 2));

        return [
            'severity' => $severity,
            'strategy' => $strategy,
            'timeline' => $timeline,
            'steps' => $finalSteps,
            'summary_text' => $summaryText,
            'rusak_count' => $rusakCount,
        ];
    }

    /**
     * Ekstrak rekomendasi hanya bila LLM aktif (abaikan pesan error konfigurasi)
     */
    private function extractLlmSteps(mixed $llmInsight): array
    {
        if (!is_array($llmInsight) || empty($llmInsight['available'])) {
            return [];
        }

        $structured = $llmInsight['structured'] ?? null;
        if (is_string($structured)) {
            $decoded = json_decode($structured, true);
            $structured = is_array($decoded) ? $decoded : null;
        }

        if (!is_array($structured)) {
            return [];
        }

        $rawRec = $structured['rekomendasi_tindakan'] ?? $structured['rekomendasi_pemeriksaan'] ?? null;
        if (is_array($rawRec)) {
            return array_values(array_filter(array_map(fn ($s) => is_string($s) ? trim(strip_tags($s)) : '', $rawRec)));
        }
        if (is_string($rawRec) && trim($rawRec) !== '') {
            return [trim(strip_tags($rawRec))];
        }

        return [];
    }

    private function saveReportImage(UploadedFile $uploadedFile, array $yoloResult, string $reportId): string
    {
        $uploadDir = public_path('uploads/inspections');
        File::ensureDirectoryExists($uploadDir);

        $safeId = Str::slug($reportId) . '-' . now()->format('YmdHis');

        $base64Keys = ['annotated_image', 'annotated_image_base64', 'result_image', 'image_base64'];
        foreach ($base64Keys as $key) {
            if (!empty($yoloResult[$key]) && is_string($yoloResult[$key])) {
                $raw = preg_replace('#^data:image/\w+;base64,#i', '', $yoloResult[$key]);
                $decoded = base64_decode($raw, true);
                if ($decoded !== false) {
                    $fileName = $safeId . '-ai.jpg';
                    File::put($uploadDir . DIRECTORY_SEPARATOR . $fileName, $decoded);
                    return asset('uploads/inspections/' . $fileName);
                }
            }
        }

        try {
            $ext = $uploadedFile->getClientOriginalExtension() ?: 'jpg';
            $fileName = $safeId . '.' . $ext;
            File::copy($uploadedFile->getRealPath(), $uploadDir . DIRECTORY_SEPARATOR . $fileName);
            return asset('uploads/inspections/' . $fileName);
        } catch (Throwable) {
            return 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=320&q=70';
        }
    }

    private function mapDamageCategory(string $label): string
    {
        $lower = strtolower($label);
        if (str_contains($lower, 'tetrapod') || str_contains($lower, 'geser') || str_contains($lower, 'shift')) {
            return 'Pergeseran Tetrapod';
        }
        if (str_contains($lower, 'retak') || str_contains($lower, 'crack') || str_contains($lower, 'spalling')) {
            return 'Retak Beton / Spalling';
        }
        if (str_contains($lower, 'erosi') || str_contains($lower, 'scour') || str_contains($lower, 'abrasi')) {
            return 'Erosi Dasar / Scour';
        }
        if (str_contains($lower, 'amblas') || str_contains($lower, 'deform') || str_contains($lower, 'settlement')) {
            return 'Amblas & Deformasi';
        }

        return 'Patah Struktur';
    }

    /**
     * Muat laporan tersimpan & otomatis perbaiki rekomendasi lama yang berisi pesan error OpenRouter
     */
    private function loadStoredReports(): array
    {
        $path = storage_path(self::REPORT_STORAGE_FILE);
        if (!File::exists($path)) {
            return [];
        }

        $decoded = json_decode(File::get($path), true);
        if (!is_array($decoded)) {
            return [];
        }

        foreach ($decoded as &$item) {
            $recText = (string) ($item['rekomendasi'] ?? '');
            $hasOpenRouterError = str_contains($recText, 'OPENROUTER_API_KEY')
                || str_contains(strtolower($recText), 'belum dikonfigurasi');

            if ($hasOpenRouterError || empty($item['rekomendasi_steps'])) {
                $keparahan = $item['keparahan_key'] ?? 'sedang';
                $totalDet = (int) ($item['total_detections'] ?? 1);
                $rusakEst = $keparahan === 'kritis' ? max(3, $totalDet) : ($keparahan === 'sedang' ? max(1, $totalDet) : 0);

                $fallback = $this->buildRemediationData([
                    'summary' => [
                        'total_detections' => max($totalDet, $rusakEst),
                        'rusak' => $rusakEst,
                        'tidak_rusak' => max(0, $totalDet - $rusakEst),
                    ],
                    'detections' => [],
                ], null);

                $item['strategi'] = $fallback['strategy'];
                $item['timeline'] = $fallback['timeline'];
                $item['rekomendasi'] = $fallback['summary_text'];
                $item['rekomendasi_steps'] = $fallback['steps'];
            }
        }
        unset($item);

        return $decoded;
    }

    private function buildDamageTypeChart(array $reports): array
    {
        $categories = [
            'Pergeseran Tetrapod' => 0,
            'Retak Beton / Spalling' => 0,
            'Erosi Dasar / Scour' => 0,
            'Amblas & Deformasi' => 0,
            'Patah Struktur' => 0,
        ];

        foreach ($reports as $r) {
            $cat = $r['kategori'] ?? 'Patah Struktur';
            if (array_key_exists($cat, $categories)) {
                $categories[$cat]++;
            } else {
                $categories['Patah Struktur']++;
            }
        }

        $total = max(1, array_sum($categories));
        $percentages = array_map(fn ($count) => (int) round(($count / $total) * 100), $categories);

        return [
            'labels' => array_keys($categories),
            'values' => array_values($percentages),
        ];
    }

    private function buildLocationChart(array $reports): array
    {
        $grouped = [];
        foreach ($reports as $r) {
            $pantai = $r['pantai'] ?? 'Lokasi Lain';
            if (!isset($grouped[$pantai])) {
                $grouped[$pantai] = ['kritis' => 0, 'sedang' => 0, 'ringan' => 0];
            }
            $sev = $r['keparahan_key'] ?? 'ringan';
            if (isset($grouped[$pantai][$sev])) {
                $grouped[$pantai][$sev]++;
            }
        }

        $grouped = array_slice($grouped, 0, 6, true);

        return [
            'labels' => array_keys($grouped),
            'kritis' => array_column($grouped, 'kritis'),
            'sedang' => array_column($grouped, 'sedang'),
            'ringan' => array_column($grouped, 'ringan'),
        ];
    }

    private function defaultReports(): array
    {
        return [
            [
                'id' => 'GR-CONG-01',
                'lokasi' => 'Pantai Congot, DIY',
                'pantai' => 'Pantai Congot',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=320&q=70',
                'box_label' => 'Pergeseran Tetrapod (95%)',
                'box_color' => '#dc2626',
                'jenis' => 'Pergeseran Unit Tetrapod (Segment Tengah)',
                'kategori' => 'Pergeseran Tetrapod',
                'keparahan' => 'Kritis / Berat',
                'keparahan_key' => 'kritis',
                'skor' => '95.4%',
                'skor_num' => 95.4,
                'tanggal' => '14 Des 2026, 10:24 WIB',
                'status' => 'Perlu Tindakan Segera',
                'status_key' => 'segera',
                'strategi' => 'Rehabilitasi Darurat & Penguatan Inti',
                'timeline' => 'Segera (1–14 Hari Kerja)',
                'rekomendasi' => 'Pemasangan ulang tetrapod 5-7 ton & penguatan dasar rip-rap pada segmen 35m-50m.',
                'rekomendasi_steps' => [
                    'Pemasangan ulang tetrapod 5-7 ton pada segmen 35m-50m.',
                    'Penguatan dasar rip-rap dan pemasangan geotekstil di kaki struktur.',
                ],
            ],
            [
                'id' => 'GR-SAN-03',
                'lokasi' => 'Pantai Sanur, Bali',
                'pantai' => 'Pantai Sanur',
                'image' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=320&q=70',
                'box_label' => 'Retak Beton (91%)',
                'box_color' => '#ea580c',
                'jenis' => 'Retak Struktur & Spalling Beton',
                'kategori' => 'Retak Beton / Spalling',
                'keparahan' => 'Sedang',
                'keparahan_key' => 'sedang',
                'skor' => '91.8%',
                'skor_num' => 91.8,
                'tanggal' => '12 Des 2026, 14:15 WIB',
                'status' => 'Dalam Evaluasi',
                'status_key' => 'evaluasi',
                'strategi' => 'Perbaikan Lokal & Stabilisasi Segmen',
                'timeline' => 'Jangka Pendek (2–4 Minggu)',
                'rekomendasi' => 'Injeksi epoxy grouting pada celah retak dan pelapisan pelindung korosi.',
                'rekomendasi_steps' => [
                    'Injeksi epoxy grouting pada celah retak struktur.',
                    'Pelapisan pelindung korosi menggunakan mortar tahan sulfat.',
                ],
            ],
            [
                'id' => 'GR-KUT-02',
                'lokasi' => 'Pantai Kuta, Bali',
                'pantai' => 'Pantai Kuta',
                'image' => 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?auto=format&fit=crop&w=320&q=70',
                'box_label' => 'Erosi Dasar (88%)',
                'box_color' => '#d97706',
                'jenis' => 'Erosi Dasar / Gerusan (Scour)',
                'kategori' => 'Erosi Dasar / Scour',
                'keparahan' => 'Sedang',
                'keparahan_key' => 'sedang',
                'skor' => '88.5%',
                'skor_num' => 88.5,
                'tanggal' => '11 Des 2026, 09:30 WIB',
                'status' => 'Pemantauan Rutin',
                'status_key' => 'pantau',
                'strategi' => 'Perbaikan Lokal & Stabilisasi Segmen',
                'timeline' => 'Jangka Pendek (2–4 Minggu)',
                'rekomendasi' => 'Penambahan batu pelindung toe protection dan evaluasi batimetri berkala.',
                'rekomendasi_steps' => [
                    'Penambahan batu pelindung toe protection pada area gerusan.',
                    'Evaluasi batimetri berkala di ujung struktur groin.',
                ],
            ],
            [
                'id' => 'GR-GLA-01',
                'lokasi' => 'Pantai Glagah, DIY',
                'pantai' => 'Pantai Glagah',
                'image' => 'https://images.unsplash.com/photo-1473116763249-2faaef81ccda?auto=format&fit=crop&w=320&q=70',
                'box_label' => 'Amblas / Deformasi (93%)',
                'box_color' => '#dc2626',
                'jenis' => 'Amblas & Deformasi Struktur',
                'kategori' => 'Amblas & Deformasi',
                'keparahan' => 'Kritis / Berat',
                'keparahan_key' => 'kritis',
                'skor' => '93.2%',
                'skor_num' => 93.2,
                'tanggal' => '09 Des 2026, 16:05 WIB',
                'status' => 'Perlu Tindakan Segera',
                'status_key' => 'segera',
                'strategi' => 'Rehabilitasi Darurat & Penguatan Inti',
                'timeline' => 'Segera (1–14 Hari Kerja)',
                'rekomendasi' => 'Stabilisasi fondasi inti dan rekonstruksi puncak struktur groin.',
                'rekomendasi_steps' => [
                    'Stabilisasi fondasi inti dan pengisian ulang underlayer.',
                    'Rekonstruksi elevasi puncak struktur groin.',
                ],
            ],
            [
                'id' => 'GR-CONG-02',
                'lokasi' => 'Pantai Congot, DIY',
                'pantai' => 'Pantai Congot',
                'image' => 'https://images.unsplash.com/photo-1468413253725-0d5181091126?auto=format&fit=crop&w=320&q=70',
                'box_label' => 'Retak Ringan (89%)',
                'box_color' => '#16a34a',
                'jenis' => 'Retak Ringan Permukaan',
                'kategori' => 'Retak Beton / Spalling',
                'keparahan' => 'Ringan',
                'keparahan_key' => 'ringan',
                'skor' => '89.1%',
                'skor_num' => 89.1,
                'tanggal' => '08 Des 2026, 11:20 WIB',
                'status' => 'Aman / Terkendali',
                'status_key' => 'aman',
                'strategi' => 'Pemeliharaan Rutin & Monitoring',
                'timeline' => 'Inspeksi Berkala (3–6 Bulan)',
                'rekomendasi' => 'Penambalan mortar permukaan pada jadwal pemeliharaan rutin.',
                'rekomendasi_steps' => [
                    'Penambalan mortar permukaan pada jadwal pemeliharaan rutin.',
                    'Dokumentasi visual berkala pasca-gelombang pasang.',
                ],
            ],
        ];
    }
}