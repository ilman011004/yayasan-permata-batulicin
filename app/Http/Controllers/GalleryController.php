<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Agenda;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /* ==============================
       ADMIN AREA
    ===============================*/

    public function index()
    {
        $galleries = Gallery::with('agenda')
            ->latest()
            ->get();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        $agendas = Agenda::orderBy('created_at','desc')->get();

        return view('admin.galleries.create', compact('agendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $photoPath = $request->file('photo')
                             ->store('galleries', 'public');

        Gallery::create([
            'agenda_id' => $request->agenda_id,
            'title'     => $request->title,
            'photo'     => $photoPath
        ]);

        return redirect()->route('admin.galleries.index')
            ->with('success','Foto berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->photo && Storage::disk('public')->exists($gallery->photo)) {
            Storage::disk('public')->delete($gallery->photo);
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success','Foto berhasil dihapus');
    }

    /* ==============================
       PUBLIC AREA
    ===============================*/

    public function publicIndex(Request $request)
    {
        $query = Gallery::with('agenda')->latest();

        // Filter jika ada agenda dipilih
        if ($request->filled('agenda')) {
            $query->where('agenda_id', $request->agenda);
        }

        $galleries = $query->get();

        // Kirim semua agenda untuk dropdown filter
        $agendas = Agenda::orderBy('tanggal_mulai','desc')->get();

        return view('galeri', compact('galleries','agendas'));
    }
}