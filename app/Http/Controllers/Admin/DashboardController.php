<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\InformationObjection;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // 1. STATISTIK DASHBOARD
        // ==========================================

        $bulanIni = Carbon::now()->startOfMonth();
        $bulanLalu = Carbon::now()->subMonth()->startOfMonth();
        $akhirBulanLalu = Carbon::now()->subMonth()->endOfMonth();

        // Menghitung perubahan persentase
        $hitungPerubahan = function ($query, $kolom = 'created_at') use (
            $bulanIni,
            $bulanLalu,
            $akhirBulanLalu
        ) {
            $sekarang = (clone $query)
                ->where($kolom, '>=', $bulanIni)
                ->where($kolom, '<=', Carbon::now())
                ->count();

            $sebelumnya = (clone $query)
                ->where($kolom, '>=', $bulanLalu)
                ->where($kolom, '<=', $akhirBulanLalu)
                ->count();

            if ($sebelumnya == 0) {
                return $sekarang > 0 ? 100 : 0;
            }

            return round(
                (($sekarang - $sebelumnya) / $sebelumnya) * 100
            );
        };

        // Informasi publik
        $informasiQuery = DB::table('public_information')
            ->whereNull('deleted_at');

        // Permohonan
        $permohonanQuery = DB::table('information_requests');

        // Keberatan
        $keberatanQuery = InformationObjection::query();

        // Berita
        $beritaQuery = DB::table('news')
            ->whereNull('deleted_at');

        // Total statistik
        $totalInformasi = (clone $informasiQuery)->count();
        $totalPermohonan = (clone $permohonanQuery)->count();
        $totalKeberatan = (clone $keberatanQuery)->count();
        $totalBerita = (clone $beritaQuery)->count();

        // Total seluruh views informasi dan berita
        $totalDilihat =
            (clone $informasiQuery)->sum('views') +
            (clone $beritaQuery)->sum('views');

        $stats = [
            [
                'label' => 'Informasi Publik',
                'value' => $totalInformasi,
                'change' => $hitungPerubahan($informasiQuery),
            ],
            [
                'label' => 'Permohonan',
                'value' => $totalPermohonan,
                'change' => $hitungPerubahan($permohonanQuery),
            ],
            [
                'label' => 'Keberatan',
                'value' => $totalKeberatan,
                'change' => $hitungPerubahan($keberatanQuery),
            ],
            [
                'label' => 'Berita',
                'value' => $totalBerita,
                'change' => $hitungPerubahan($beritaQuery),
            ],
            [
                'label' => 'Total Dilihat',
                'value' => $totalDilihat,
                'change' => 0,
            ],
        ];

        // ==========================================
        // 2. GRAFIK AKTIVITAS PERMOHONAN 7 HARI
        // ==========================================

        $awalMinggu = Carbon::now()->startOfWeek(Carbon::MONDAY);

        $labels = [];
        $values = [];

        for ($i = 0; $i < 7; $i++) {

            $tanggal = $awalMinggu->copy()->addDays($i);

            $labels[] = [
                'Mon' => 'Sen',
                'Tue' => 'Sel',
                'Wed' => 'Rab',
                'Thu' => 'Kam',
                'Fri' => 'Jum',
                'Sat' => 'Sab',
                'Sun' => 'Min',
            ][$tanggal->format('D')];

            $values[] = DB::table('information_requests')
                ->whereDate('created_at', $tanggal->toDateString())
                ->count();
        }

        $chart = [
            'labels' => $labels,
            'values' => $values,
        ];

        // ==========================================
        // 3. PERMOHONAN TERBARU
        // ==========================================

        $permohonanTerbaru = DB::table('information_requests')
            ->select([
                'id',
                'tracking_code as no_registrasi',
                'applicant_name as nama',
                'status',
                'created_at',
            ])
            ->latest('created_at')
            ->limit(5)
            ->get();

        // ==========================================
        // 4. INFORMASI PUBLIK TERBARU
        // ==========================================

        $informasiTerbaru = DB::table('public_information')
            ->whereNull('deleted_at')
            ->select([
                'id',
                'title as judul',
                'category_id as kategori',
                'views as unduhan',
                'created_at',
            ])
            ->latest('created_at')
            ->limit(5)
            ->get();

        // ==========================================
        // 5. TAMPILKAN DASHBOARD
        // ==========================================

        return view('admin.dashboard', compact(
            'stats',
            'chart',
            'permohonanTerbaru',
            'informasiTerbaru'
        ));
    }
}
