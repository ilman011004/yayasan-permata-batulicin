<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ContactService;

class KontakController extends Controller
{
    protected ContactService $service;

    public function __construct(ContactService $service)
    {
        $this->service = $service;
    }

    // kirim pesan user
    public function kirim(Request $request)
    {
        $this->service->sendMessage($request);

        return back()->with('success', 'Pesan berhasil dikirim!');
    }

    // detail pesan
    public function show(int $id)
    {
        $pesan = $this->service->show($id);

        return view('admin.detail_pesan', compact('pesan'));
    }

    // reply pesan
    public function reply(Request $request, int $id)
    {
        $this->service->reply($request, $id);

        return back()->with('success', 'Balasan berhasil dikirim!');
    }

    // hapus pesan
    public function destroy(int $id)
    {
        $this->service->destroy($id);

        return back()->with('success', 'Pesan dihapus');
    }
}