<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Participant;
use App\Services\ParticipantService;
use App\Http\Requests\StoreParticipantRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParticipantController extends Controller
{
    protected ParticipantService $service;

    public function __construct(ParticipantService $service)
    {
        $this->service = $service;
    }

    /* =========================
        FORM USER
    ========================= */
    public function create(Agenda $agenda)
    {
        return view('participants.create', compact('agenda'));
    }

    public function store(StoreParticipantRequest $request, Agenda $agenda)
    {
        $this->service->register(
            $request->validated(),
            $agenda,
            Auth::id()
        );

        return redirect()
            ->route('agenda', ['detail' => $agenda->id])
            ->with('success', 'Pendaftaran berhasil dikirim');
    }

    /* =========================
        ADMIN LIST
    ========================= */
    public function adminIndex(Request $request)
    {
        $data = $this->service->getAdminData($request);

        return view('admin.participants.index', $data);
    }

    /* =========================
        APPROVE
    ========================= */
    public function approve(Participant $participant)
    {
        $this->service->updateStatus($participant, 'approved');

        return back()->with('success', 'Peserta berhasil disetujui');
    }

    /* =========================
        REJECT
    ========================= */
    public function reject(Participant $participant)
    {
        $this->service->updateStatus($participant, 'rejected');

        return back()->with('success', 'Peserta berhasil ditolak');
    }
}