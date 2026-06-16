<?php

namespace App\Services;

use App\Models\Agenda;
use Illuminate\Support\Facades\Storage;

class AgendaService
{
    public function createAgenda(array $data, $foto)
    {
        $data['foto'] = $foto->store('agenda', 'public');

        return Agenda::create($data);
    }

    public function updateAgenda(Agenda $agenda, array $data, $foto = null)
    {
        if ($foto) {
            if ($agenda->foto) {
                Storage::disk('public')->delete($agenda->foto);
            }

            $data['foto'] = $foto->store('agenda', 'public');
        }

        $agenda->update($data);

        return $agenda;
    }

    public function deleteAgenda(Agenda $agenda)
    {
        if ($agenda->foto) {
            Storage::disk('public')->delete($agenda->foto);
        }

        return $agenda->delete();
    }
}