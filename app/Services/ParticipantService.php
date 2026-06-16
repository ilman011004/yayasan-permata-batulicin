<?php

namespace App\Services;

use App\Models\Participant;
use App\Models\Agenda;
use Illuminate\Http\Request;

class ParticipantService
{
   public function register(array $data, Agenda $agenda, int $userId)
    {
        // cek sudah daftar
        $exists = Participant::where('agenda_id', $agenda->id)
            ->where('user_id', $userId)
            ->exists();

        if ($exists) {
            abort(403, 'Anda sudah terdaftar di agenda ini.');
        }

        // upload KTP
        $data['ktp'] = request()->file('ktp')->store('ktp', 'public');

        $data['agenda_id'] = $agenda->id;
        $data['user_id'] = $userId;
        $data['status'] = 'pending';

        return Participant::create($data);
    }

    public function getAdminData(Request $request)
    {
        $query = Participant::with('agenda');

        if ($request->filled('kategori')) {
            $query->where('kategori_peserta', $request->kategori);
        }

        $participants = $query->latest()->get();

        return [
            'participants' => $participants,
            'total' => $participants->count(),
            'laki' => $participants->where('jenis_kelamin', 'L')->count(),
            'perempuan' => $participants->where('jenis_kelamin', 'P')->count(),
        ];
    }

    public function updateStatus(Participant $participant, string $status)
    {
        return $participant->update([
            'status' => $status
        ]);
    }
}