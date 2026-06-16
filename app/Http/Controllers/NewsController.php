<?php

namespace App\Http\Controllers;

use App\Services\NewsService;
use App\Http\Requests\StoreNewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    protected NewsService $service;

    public function __construct(NewsService $service)
    {
        $this->service = $service;
    }

    /* ================= ADMIN ================= */

    public function index()
    {
        $news = $this->service->index();
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(StoreNewsRequest $request)
    {
        $this->service->store($request->validated(), $request);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $news = $this->service->find($id);
        return view('admin.news.edit', compact('news'));
    }

    public function update(UpdateNewsRequest $request, int $id)
    {
        $this->service->update($id, $request->validated(), $request);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diupdate');
    }

    public function destroy(int $id)
    {
        $this->service->destroy($id);

        return back()->with('success', 'Berita berhasil dihapus');
    }

    /* ================= PUBLIC ================= */

    public function publicIndex(Request $request)
    {
        $news = $this->service->publicList($request);
        return view('berita', compact('news'));
    }

    public function show(int $id)
    {
        $news = $this->service->find($id);
        return view('berita.detail', compact('news'));
    }
}