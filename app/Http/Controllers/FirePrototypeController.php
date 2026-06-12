<?php

namespace App\Http\Controllers;

use App\Models\FireIncident;
use App\Models\IncidentTimeline;
use App\Models\Volunteer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class FirePrototypeController extends Controller
{
    public function guestDashboard()
    {
        return view('guest.dashboard');
    }

    public function userDashboard(Request $request)
    {
        return view('user.dashboard', $this->buildDashboardData($request, false));
    }

    public function adminDashboard(Request $request)
    {
        return view('admin.dashboard', $this->buildDashboardData($request, true));
    }

    public function storePanic(Request $request)
    {
        $validated = $request->validate([
            'location' => ['required', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:30'],
            'reporter_name' => ['nullable', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ], [
            'location.required' => 'Lokasi kejadian wajib diisi.',
            'latitude.required' => 'Tandai lokasi di peta terlebih dahulu.',
            'longitude.required' => 'Tandai lokasi di peta terlebih dahulu.',
        ]);

        $user = $request->user();
        $reporterName = $validated['reporter_name']
            ?? ($user?->name ?? 'Tamu');
        $phone = $validated['phone'] ?? ($user ? 'Akun terdaftar' : 'Tidak diisi');

        $incident = FireIncident::query()->create([
            'user_id' => $user?->id,
            'reporter_name' => $reporterName,
            'phone' => $phone,
            'location' => $validated['location'],
            'severity_level' => 'Kritis',
            'source_risk' => 'Lainnya',
            'near_lpg' => false,
            'description' => '[PANIC] Laporan darurat melalui tombol PANIC SiDamkar.',
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'occurred_at' => now(),
            'priority_level' => 1,
            'status' => 'Dilaporkan',
        ]);

        $this->writeTimeline($incident, 'Dilaporkan', 'Tombol PANIC ditekan — laporan darurat masuk sistem.');
        $this->sendPriorityAlertIfNeeded($incident);

        $redirectRoute = $user?->role === 'user'
            ? 'user.dashboard'
            : 'guest.dashboard';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Laporan darurat PANIC berhasil dikirim! Tim siaga segera diberitahu.');
    }

    public function storeReport(Request $request)
    {
        $validated = $request->validate([
            'reporter_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'location' => ['required', 'string', 'max:200'],
            'severity_level' => ['required', 'in:Rendah,Sedang,Tinggi,Kritis'],
            'source_risk' => ['required', 'in:Listrik,Gas,Dapur,Pembakaran Sampah,Lainnya'],
            'near_lpg' => ['nullable', 'boolean'],
            'description' => ['required', 'string', 'max:2000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'occurred_at' => ['required', 'date'],
        ]);

        $priorityLevel = $this->calculatePriority(
            $validated['severity_level'],
            $validated['source_risk'],
            (bool) ($validated['near_lpg'] ?? false)
        );

        $user = $request->user();

        $incident = FireIncident::query()->create([
            ...$validated,
            'user_id' => $user?->id,
            'reporter_name' => $user?->name ?? $validated['reporter_name'],
            'near_lpg' => (bool) ($validated['near_lpg'] ?? false),
            'priority_level' => $priorityLevel,
            'status' => 'Dilaporkan',
        ]);

        $this->writeTimeline($incident, 'Dilaporkan', 'Laporan baru diterima dari pengguna terdaftar.');
        $this->sendPriorityAlertIfNeeded($incident);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Laporan kebakaran berhasil dikirim.');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildDashboardData(Request $request, bool $isAdmin): array
    {
        $validatedFilter = $request->validate([
            'status' => ['nullable', 'in:Dilaporkan,Diverifikasi,Dalam Penanganan,Selesai'],
            'priority' => ['nullable', 'in:1,2,3,4'],
            'periode' => ['nullable', 'in:harian,mingguan,bulanan'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $periode = $validatedFilter['periode'] ?? 'bulanan';
        $rentangHari = match ($periode) {
            'harian' => 1,
            'mingguan' => 7,
            default => 30,
        };
        $mulaiPeriode = now()->subDays($rentangHari - 1)->startOfDay();
        $userId = $isAdmin ? null : $request->user()?->id;

        $applyFilters = function ($query) use ($validatedFilter, $mulaiPeriode, $userId) {
            $query->with('timelines')->latest('occurred_at');

            if ($userId) {
                $query->where('user_id', $userId);
            }

            if (!empty($validatedFilter['priority'])) {
                $query->where('priority_level', (int) $validatedFilter['priority']);
            }

            if (!empty($validatedFilter['q'])) {
                $keyword = $validatedFilter['q'];
                $query->where(function ($inner) use ($keyword) {
                    $inner
                        ->where('location', 'like', "%{$keyword}%")
                        ->orWhere('reporter_name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            }

            $query->where('occurred_at', '>=', $mulaiPeriode);

            return $query;
        };

        $statsBase = FireIncident::query();
        if ($userId) {
            $statsBase->where('user_id', $userId);
        }

        $stats = [
            'total_reports' => (clone $statsBase)->count(),
            'critical_reports' => (clone $statsBase)->where('severity_level', 'Kritis')->count(),
            'priority_one_reports' => (clone $statsBase)->where('priority_level', 1)->count(),
            'active_reports' => (clone $statsBase)->whereIn('status', ['Dilaporkan', 'Diverifikasi', 'Dalam Penanganan'])->count(),
            'resolved_reports' => (clone $statsBase)->where('status', 'Selesai')->count(),
        ];

        $volunteers = Volunteer::query()
            ->orderByDesc('on_duty')
            ->orderBy('name')
            ->get();

        if ($isAdmin) {
            $activeQuery = $applyFilters(FireIncident::query())
                ->whereIn('status', ['Dilaporkan', 'Diverifikasi', 'Dalam Penanganan']);

            if (!empty($validatedFilter['status']) && $validatedFilter['status'] !== 'Selesai') {
                $activeQuery->where('status', $validatedFilter['status']);
            }

            $activeIncidents = $activeQuery->take(30)->get();

            $historyQuery = $applyFilters(FireIncident::query())->where('status', 'Selesai');
            $historyIncidents = $historyQuery->take(30)->get();

            $incidents = $activeIncidents;
            $mapSource = $activeIncidents->concat($historyIncidents);
        } else {
            $userQuery = $applyFilters(FireIncident::query());

            if (!empty($validatedFilter['status'])) {
                $userQuery->where('status', $validatedFilter['status']);
            }

            $incidents = $userQuery->take(20)->get();
            $activeIncidents = collect();
            $historyIncidents = collect();
            $mapSource = $incidents;
        }

        $mapPoints = $mapSource
            ->filter(fn (FireIncident $incident) => $incident->latitude && $incident->longitude)
            ->values()
            ->map(fn (FireIncident $incident) => [
                'lat' => $incident->latitude,
                'lng' => $incident->longitude,
                'label' => $incident->location,
                'priority' => $incident->priority_level,
                'severity' => $incident->severity_level,
            ]);

        $trendSource = $applyFilters(FireIncident::query()->select(['occurred_at', 'user_id']))->get();

        $trendLabels = [];
        $trendData = [];
        for ($i = $rentangHari - 1; $i >= 0; $i--) {
            $day = now()->subDays($i)->startOfDay();
            $trendLabels[] = $day->format('d M');
            $trendData[] = $trendSource->filter(
                fn (FireIncident $incident) => $incident->occurred_at?->isSameDay($day)
            )->count();
        }

        $ringkasanBase = FireIncident::query();
        if ($userId) {
            $ringkasanBase->where('user_id', $userId);
        }

        $ringkasanPeriode = [
            'harian' => (clone $ringkasanBase)->where('occurred_at', '>=', now()->startOfDay())->count(),
            'mingguan' => (clone $ringkasanBase)->where('occurred_at', '>=', now()->subDays(6)->startOfDay())->count(),
            'bulanan' => (clone $ringkasanBase)->where('occurred_at', '>=', now()->subDays(29)->startOfDay())->count(),
        ];

        $latestQuery = FireIncident::query()->latest('occurred_at');
        if ($userId) {
            $latestQuery->where('user_id', $userId);
        }

        $dashboardRoute = $isAdmin ? route('admin.dashboard') : route('user.dashboard');

        return [
            'incidents' => $incidents,
            'activeIncidents' => $activeIncidents ?? collect(),
            'historyIncidents' => $historyIncidents ?? collect(),
            'stats' => $stats,
            'volunteers' => $volunteers,
            'mapPoints' => $mapPoints,
            'trendLabels' => $trendLabels,
            'trendData' => $trendData,
            'ringkasanPeriode' => $ringkasanPeriode,
            'periodeAktif' => $periode,
            'judulTren' => match ($periode) {
                'harian' => 'Tren Laporan 1 Hari Terakhir',
                'mingguan' => 'Tren Laporan 7 Hari Terakhir',
                default => 'Tren Laporan 30 Hari Terakhir',
            },
            'latestIncidentId' => $latestQuery->value('id'),
            'isAdmin' => $isAdmin,
            'dashboardRoute' => $dashboardRoute,
            'filters' => [
                'status' => $validatedFilter['status'] ?? '',
                'priority' => $validatedFilter['priority'] ?? '',
                'periode' => $periode,
                'q' => $validatedFilter['q'] ?? '',
            ],
        ];
    }

    public function updateStatus(Request $request, FireIncident $incident)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Diverifikasi,Dalam Penanganan,Selesai'],
        ]);

        $status = $validated['status'];
        $note = match ($status) {
            'Diverifikasi' => 'Status diperbarui manual oleh operator: lokasi dan data sudah diverifikasi.',
            'Dalam Penanganan' => 'Status diperbarui manual oleh operator: tim sedang menangani kejadian.',
            'Selesai' => 'Status diperbarui manual oleh operator: kejadian selesai dan area dinyatakan aman.',
            default => 'Status diperbarui.',
        };

        $incident->update([
            'status' => $status,
        ]);

        $timelineStatus = $status === 'Dalam Penanganan' ? 'Ditangani' : $status;
        $this->writeTimeline($incident, $timelineStatus, $note);

        return back()->with('success', "Status insiden di {$incident->location} diperbarui menjadi {$status}.");
    }

    public function incidentsApi()
    {
        return response()->json(
            FireIncident::query()
                ->with('timelines')
                ->latest('occurred_at')
                ->take(20)
                ->get()
        );
    }

    public function exportPdf(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'doc_status' => ['nullable', 'in:DRAFT,FINAL'],
        ]);

        $startDate = !empty($validated['start_date'])
            ? Carbon::parse($validated['start_date'])->startOfDay()
            : now()->startOfMonth();
        $endDate = !empty($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->endOfDay()
            : now()->endOfMonth();
        $docStatus = $validated['doc_status'] ?? 'FINAL';

        $incidents = FireIncident::query()
            ->with('timelines')
            ->whereBetween('occurred_at', [$startDate, $endDate])
            ->latest('occurred_at')
            ->get();

        $volunteers = Volunteer::query()
            ->orderByDesc('on_duty')
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('fire-report-pdf', [
            'incidents' => $incidents,
            'volunteers' => $volunteers,
            'generatedAt' => now(),
            'periodStart' => $startDate,
            'periodEnd' => $endDate,
            'documentNo' => 'LAP-KEBAKARAN/' . now()->format('Ymd') . '/' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT),
            'docStatus' => $docStatus,
            'summary' => [
                'total' => $incidents->count(),
                'priority1' => $incidents->where('priority_level', 1)->count(),
                'resolved' => $incidents->where('status', 'Selesai')->count(),
                'active' => $incidents->whereIn('status', ['Dilaporkan', 'Diverifikasi', 'Dalam Penanganan'])->count(),
            ],
            'institution' => [
                'city' => 'Pemerintah Kelurahan Setempat',
                'unit' => 'Posko SiDamkar Permukiman',
                'address' => 'Jl. Lingkungan Padat No. 12, RW 06',
            ],
        ])->setPaper('a4', 'portrait');

        return $pdf->download('rekap-insiden-kebakaran-' . now()->format('Ymd-His') . '.pdf');
    }

    public function simulate(Request $request)
    {
        $validated = $request->validate([
            'count' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $count = $validated['count'] ?? 5;
        $locations = [
            'Gang Melati RT 02/RW 05',
            'Blok C dekat pos ronda',
            'Area kios sembako RT 04',
            'Belakang mushola Al-Huda',
            'Gang sempit dekat rumah petak',
            'Area pasar lingkungan RW 06',
        ];
        $severities = ['Merah', 'Hijau'];
        $sources = ['Listrik', 'Gas', 'Dapur', 'Pembakaran Sampah', 'Lainnya'];
        $reporters = ['Warga', 'Ketua RT', 'Relawan'];
        $baseLat = -6.2088;
        $baseLng = 106.8456;

        for ($i = 0; $i < $count; $i++) {
            $severity = Arr::random($severities);
            $source = Arr::random($sources);
            $nearLpg = (bool) random_int(0, 1);
            $priority = $this->calculatePriority($severity, $source, $nearLpg);
            $lat = $baseLat + (random_int(-50, 50) / 10000);
            $lng = $baseLng + (random_int(-50, 50) / 10000);

            $incident = FireIncident::query()->create([
                'reporter_name' => Arr::random($reporters) . ' Simulasi',
                'phone' => '08' . random_int(111111111, 999999999),
                'location' => Arr::random($locations),
                'severity_level' => $severity,
                'source_risk' => $source,
                'near_lpg' => $nearLpg,
                'priority_level' => $priority,
                'description' => 'Data simulasi otomatis untuk pengujian dashboard dan koordinasi respons cepat.',
                'status' => 'Dalam Penanganan',
                'latitude' => $lat,
                'longitude' => $lng,
                'occurred_at' => now()->subMinutes(random_int(10, 240)),
            ]);

            $this->writeTimeline($incident, 'Dilaporkan', 'Data simulasi dibuat oleh sistem.');
            $this->writeTimeline($incident, 'Diverifikasi', 'Sistem simulasi menandai titik sebagai valid.');
            $this->writeTimeline($incident, 'Ditangani', 'Simulasi tim bergerak ke lokasi.');
            $this->sendPriorityAlertIfNeeded($incident);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', "Berhasil membuat {$count} data insiden simulasi.");
    }

    private function calculatePriority(string $severity, string $sourceRisk, bool $nearLpg): int
    {
        if ($severity === 'Kritis' || ($severity === 'Tinggi' && $nearLpg) || ($sourceRisk === 'Gas' && $nearLpg)) {
            return 1;
        }

        if ($severity === 'Tinggi' || ($severity === 'Sedang' && $nearLpg) || $sourceRisk === 'Gas') {
            return 2;
        }

        if ($severity === 'Sedang') {
            return 3;
        }

        return 4;
    }

    private function writeTimeline(FireIncident $incident, string $status, string $note): void
    {
        IncidentTimeline::query()->create([
            'fire_incident_id' => $incident->id,
            'status' => $status,
            'note' => $note,
            'changed_at' => now(),
        ]);
    }

    private function sendPriorityAlertIfNeeded(FireIncident $incident): void
    {
        if ($incident->priority_level !== 1) {
            return;
        }

        $message = sprintf(
            "ALERT PRIORITAS 1\nLokasi: %s\nSumber: %s\nPelapor: %s (%s)\nWaktu: %s",
            $incident->location,
            $incident->source_risk,
            $incident->reporter_name,
            $incident->phone,
            optional($incident->occurred_at)->format('d M Y H:i')
        );

        $telegramBotToken = env('TELEGRAM_BOT_TOKEN');
        $telegramChatId = env('TELEGRAM_CHAT_ID');
        if ($telegramBotToken && $telegramChatId) {
            try {
                Http::timeout(5)->post("https://api.telegram.org/bot{$telegramBotToken}/sendMessage", [
                    'chat_id' => $telegramChatId,
                    'text' => $message,
                ]);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        logger()->warning('Priority 1 fire alert', [
            'incident_id' => $incident->id,
            'location' => $incident->location,
            'message' => $message,
        ]);
    }
}