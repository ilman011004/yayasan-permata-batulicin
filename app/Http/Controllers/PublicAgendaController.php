<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;
use Carbon\Carbon;

class PublicAgendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Agenda::query();

        /*
        |--------------------------------------------------
        | SEARCH
        |--------------------------------------------------
        */
        if ($request->filled('search')) {
            $query->where('nama_kegiatan', 'like', '%' . $request->search . '%');
        }

        /*
        |--------------------------------------------------
        | FILTER KATEGORI
        |--------------------------------------------------
        */
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        /*
        |--------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------
        */
        if ($request->filled('status')) {
            $today = Carbon::today();

            if ($request->status === 'akan-datang') {
                $query->whereDate('tanggal_mulai', '>', $today);
            }

            if ($request->status === 'berlangsung') {
                $query->whereDate('tanggal_mulai', '<=', $today)
                      ->whereDate('tanggal_selesai', '>=', $today);
            }

            if ($request->status === 'selesai') {
                $query->whereDate('tanggal_selesai', '<', $today);
            }
        }

        /*
        |--------------------------------------------------
        | AMBIL DATA AGENDA
        | URUTAN: Akan Datang -> Berlangsung -> Selesai
        |--------------------------------------------------
        */
        $agendas = $query
            ->orderByRaw("
                CASE
                    WHEN tanggal_mulai > CURDATE() THEN 1
                    WHEN tanggal_mulai <= CURDATE() 
                         AND tanggal_selesai >= CURDATE() THEN 2
                    ELSE 3
                END
            ")
            ->orderBy('tanggal_mulai', 'asc')
            ->get();

        /*
        |--------------------------------------------------
        | AGENDA TERPILIH (HANYA JIKA KLIK DETAIL)
        |--------------------------------------------------
        */
        $selectedAgenda = null;

        if ($request->filled('detail')) {
            $selectedAgenda = Agenda::find($request->detail);
        }

        /*
        |--------------------------------------------------
        | KIRIM KE VIEW
        |--------------------------------------------------
        */
        return view('agenda.index', [
            'agendas' => $agendas,
            'selectedAgenda' => $selectedAgenda,
        ]);
    }
}
