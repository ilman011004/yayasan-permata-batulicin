<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Participant;
use App\Models\Visit; // ← Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        /* ================= FILTER TAHUN ================= */
        $year = $request->year ?? now()->year;

        /* ================= TOTAL UTAMA ================= */
        $totalAgenda = Agenda::whereYear('tanggal_mulai', $year)->count();

        $totalPeserta = Participant::whereYear('created_at', $year)->count();

        /* ================= STATUS VALIDASI ================= */
        $totalPending = Participant::whereYear('created_at', $year)
            ->where('status', 'pending')
            ->count();

        $totalApproved = Participant::whereYear('created_at', $year)
            ->where('status', 'approved')
            ->count();

        $totalRejected = Participant::whereYear('created_at', $year)
            ->where('status', 'rejected')
            ->count();

        /* ================= LABEL BULAN ================= */
        $bulanLabels = [
            'Jan','Feb','Mar','Apr','Mei','Jun',
            'Jul','Agu','Sep','Okt','Nov','Des'
        ];

        /* ================= PESERTA BULANAN ================= */
        $pesertaBulanan = [];

        foreach (range(1, 12) as $bulan) {
            $pesertaBulanan[] = Participant::whereYear('created_at', $year)
                ->whereMonth('created_at', $bulan)
                ->count();
        }

        /* ================= KUNJUNGAN REAL ================= */
        $totalKunjungan = Visit::whereYear('created_at', $year)->count();

        $kunjunganBulanan = [];

        foreach (range(1, 12) as $bulan) {
            $kunjunganBulanan[] = Visit::whereYear('created_at', $year)
                ->whereMonth('created_at', $bulan)
                ->count();
        }

        /* ================= GENDER ================= */
        $genderRaw = Participant::select(
                DB::raw("
                    CASE
                        WHEN LOWER(jenis_kelamin) IN ('l','laki','laki-laki','lakilaki')
                            THEN 'Laki-laki'
                        WHEN LOWER(jenis_kelamin) IN ('p','perempuan')
                            THEN 'Perempuan'
                        ELSE 'Lainnya'
                    END AS gender
                "),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', $year)
            ->groupBy('gender')
            ->get();

        $totalLaki = optional(
            $genderRaw->where('gender', 'Laki-laki')->first()
        )->total ?? 0;

        $totalPerempuan = optional(
            $genderRaw->where('gender', 'Perempuan')->first()
        )->total ?? 0;

        $genderLabels = ['Laki-laki', 'Perempuan'];
        $genderData = [$totalLaki, $totalPerempuan];

        /* ================= RETURN VIEW ================= */
        return view('admin.dashboard', compact(
            'year',
            'totalAgenda',
            'totalPeserta',
            'totalPending',
            'totalApproved',
            'totalRejected',
            'bulanLabels',
            'pesertaBulanan',
            'totalKunjungan',
            'kunjunganBulanan',
            'genderLabels',
            'genderData',
            'totalLaki',
            'totalPerempuan'
        ));
    }
}
