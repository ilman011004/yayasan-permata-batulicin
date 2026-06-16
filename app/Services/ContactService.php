<?php

namespace App\Services;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    // kirim pesan user
    public function sendMessage(Request $request): bool
    {
        $data = $request->validate([
            'nama'  => 'required',
            'email' => 'required|email',
            'pesan' => 'required'
        ]);

        Contact::create($data);

        $this->sendEmailToAdmin($data);

        return true;
    }

    // inbox admin
    public function inbox()
    {
        return Contact::latest()->get();
    }

    // detail + read status
    public function show(int $id)
    {
        $pesan = Contact::findOrFail($id);
        $pesan->update(['dibaca' => true]);

        return $pesan;
    }

    // reply pesan
    public function reply(Request $request, int $id): bool
    {
        $request->validate([
            'balasan' => 'required'
        ]);

        $pesan = Contact::findOrFail($id);

        if (!$pesan->email) {
            return false;
        }

        Mail::send([], [], function ($message) use ($pesan, $request) {
            $message->to($pesan->email)
                ->subject('Balasan dari Yayasan Permata Batulicin')
                ->replyTo(config('mail.admin') ?? config('mail.from.address'))
                ->html("
                    <div style='font-family:Arial'>
                        <h3>Yayasan Permata Batulicin</h3>
                        <p>Halo {$pesan->nama},</p>
                        <p>" . nl2br(e($request->balasan)) . "</p>
                        <p>Salam Admin</p>
                    </div>
                ");
        });

        return true;
    }

    // delete pesan
    public function destroy(int $id): bool
    {
        return Contact::findOrFail($id)->delete();
    }

    // email ke admin
    private function sendEmailToAdmin(array $data): void
    {
        Mail::send([], [], function ($message) use ($data) {
            $message->to(config('mail.admin') ?? config('mail.from.address'))
                ->subject('Pesan Baru Website')
                ->replyTo($data['email'], $data['nama'])
                ->html("
                    <div style='font-family:Arial'>
                        <h3>Pesan Baru dari Website</h3>
                        <p><b>Nama:</b> {$data['nama']}</p>
                        <p><b>Email:</b> {$data['email']}</p>
                        <p><b>Pesan:</b><br>" . nl2br(e($data['pesan'])) . "</p>
                    </div>
                ");
        });
    }
}