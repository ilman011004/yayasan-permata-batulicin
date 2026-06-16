<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Agenda;
use App\Models\Participant;
use App\Models\Visit;

class HomeController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | BERITA TERBARU
        |--------------------------------------------------------------------------
        */

        $news = News::whereDate('publish_date', '<=', now())
                    ->orderBy('publish_date', 'desc')
                    ->take(3)
                    ->get();


        /*
        |--------------------------------------------------------------------------
        | AGENDA TERBARU
        |--------------------------------------------------------------------------
        */

        $agendas = Agenda::orderBy('tanggal_mulai', 'desc')
                         ->take(3)
                         ->get();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK PESERTA
        |--------------------------------------------------------------------------
        */

        $totalPendaftar = Participant::count();

        // Fleksibel untuk L, laki-laki, Laki-laki, dll
        $laki = Participant::whereIn('jenis_kelamin', [
            'L', 
            'l', 
            'Laki-laki', 
            'laki-laki'
        ])->count();

        $perempuan = Participant::whereIn('jenis_kelamin', [
            'P', 
            'p', 
            'Perempuan', 
            'perempuan'
        ])->count();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK LAINNYA
        |--------------------------------------------------------------------------
        */

        $totalVisit = Visit::count();

        $totalAgenda = Agenda::count();

        $totalProgram = Agenda::count();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('beranda', [
            'news' => $news,
            'agendas' => $agendas,
            'totalPendaftar' => $totalPendaftar,
            'laki' => $laki,
            'perempuan' => $perempuan,
            'totalVisit' => $totalVisit,
            'totalAgenda' => $totalAgenda,
            'totalProgram' => $totalProgram
        ]);
    }
}