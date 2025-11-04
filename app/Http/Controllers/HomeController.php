<?php

namespace App\Http\Controllers;

use App\Models\KalenderRitual;
use App\Models\Artikel;
use App\Models\ModulPembelajaran;
use App\Models\PetaBudaya;
use App\Models\Contact;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Statistik Utama
        $stats = [
            'total_artikel' => Artikel::count(),
            'artikel_aktif' => Artikel::where('is_active', true)->count(),
            'total_ritual' => KalenderRitual::count(),
            'ritual_aktif' => KalenderRitual::where('status', true)->count(),
            'total_modul' => ModulPembelajaran::count(),
            'modul_aktif' => ModulPembelajaran::where('is_active', 'aktif')->count(),
            'total_lokasi_budaya' => PetaBudaya::count(),
            'lokasi_aktif' => PetaBudaya::where('is_active', true)->count(),
            'total_kontak' => Contact::count(),
            'kontak_belum_dibaca' => Contact::where('is_read', false)->count(),
            'total_users' => User::count(),
        ];

        // Data untuk Chart - Artikel per Bulan (6 bulan terakhir)
        $artikelChart = $this->getArtikelPerBulan();

        // Data untuk Chart - Modul per Status
        $modulChart = $this->getModulPerStatus();

        // Modul Populer
        $modulPopuler = $this->getModulPopuler();

        // Activity Log Terbaru
        $activityLogs = $this->getRecentActivities();

        // Kontak Terbaru yang belum dibaca
        $kontakTerbaru = Contact::where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'artikelChart',
            'modulChart',
            'modulPopuler', // Updated variable
            'activityLogs',
            'kontakTerbaru'
        ));
    }

    /**
     * Get artikel data per bulan untuk chart
     */
    private function getArtikelPerBulan()
    {
        $months = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');

            $count = Artikel::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $data[] = $count;
        }

        return [
            'labels' => $months,
            'data' => $data
        ];
    }

    /**
     * Get modul data per status untuk pie chart
     */
    private function getModulPerStatus()
    {
        $aktif = ModulPembelajaran::where('is_active', 'aktif')->count();
        $tidak_aktif = ModulPembelajaran::where('is_active', 'tidak_aktif')->count();
        $draft = ModulPembelajaran::where('is_active', 'draft')->count();

        return [
            'labels' => ['Aktif', 'Tidak Aktif', 'Draft'],
            'data' => [$aktif, $tidak_aktif, $draft],
            'colors' => ['#28a745', '#dc3545', '#ffc107']
        ];
    }

    private function getModulPopuler()
    {
        return ModulPembelajaran::where('is_active', 'aktif')
            ->orderBy('view', 'desc')
            ->limit(5)
            ->get();
    }

    /**
     * Get ritual terdekat
     */
    private function getRitualTerdekat()
    {
        $currentMonth = Carbon::now()->month;
        $currentDay = Carbon::now()->day;

        return KalenderRitual::where('status', true)
            ->where(function ($query) use ($currentMonth, $currentDay) {
                $query->where('bulan', $currentMonth)
                    ->where('tanggal', '>=', $currentDay)
                    ->orWhere('bulan', '>', $currentMonth);
            })
            ->orderBy('bulan')
            ->orderBy('tanggal')
            ->limit(5)
            ->get();
    }

    /**
     * Get recent activities dari ActivityLog
     */
    private function getRecentActivities()
    {
        return ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get()
            ->map(function ($log) {
                return [
                    'type' => $log->activity_type,
                    'action' => $log->description,
                    'user' => $log->user->name ?? 'System',
                    'time' => $log->created_at->diffForHumans(),
                    'icon' => $this->getIconByType($log->activity_type),
                    'color' => $this->getColorByType($log->activity_type)
                ];
            });
    }

    private function getIconByType($type)
    {
        $icons = [
            'create' => 'ti-plus',
            'update' => 'ti-pencil',
            'delete' => 'ti-trash',
            'login' => 'ti-user',
            'logout' => 'ti-power-off',
            'read' => 'ti-eye',
            'view' => 'ti-eye',
            'activate' => 'ti-check',
            'deactivate' => 'ti-close'
        ];

        return $icons[$type] ?? 'ti-info';
    }

    private function getColorByType($type)
    {
        $colors = [
            'create' => 'success',
            'update' => 'info',
            'delete' => 'danger',
            'login' => 'primary',
            'logout' => 'secondary',
            'read' => 'warning',
            'view' => 'warning',
            'activate' => 'success',
            'deactivate' => 'danger'
        ];

        return $colors[$type] ?? 'secondary';
    }
}
