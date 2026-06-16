<?php

namespace App\Services;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NewsService
{
    /* =======================
        ADMIN FUNCTIONS
    ======================= */

    public function index(): Collection
    {
        return News::orderBy('publish_date', 'desc')->get();
    }

    public function find(int $id): News
    {
        return News::findOrFail($id);
    }

    public function store(array $data, Request $request): News
    {
        $data['photo']   = $this->upload($request->file('photo'));
        $data['photo_2'] = $this->upload($request->file('photo_2'));
        $data['photo_3'] = $this->upload($request->file('photo_3'));

        return News::create($data);
    }

    public function update(int $id, array $data, Request $request): News
    {
        $news = News::findOrFail($id);

        if ($request->file('photo')) {
            $this->delete($news->photo);
            $data['photo'] = $this->upload($request->file('photo'));
        }

        if ($request->file('photo_2')) {
            $this->delete($news->photo_2);
            $data['photo_2'] = $this->upload($request->file('photo_2'));
        }

        if ($request->file('photo_3')) {
            $this->delete($news->photo_3);
            $data['photo_3'] = $this->upload($request->file('photo_3'));
        }

        $news->update($data);

        return $news;
    }

    public function destroy(int $id): bool
    {
        $news = News::findOrFail($id);

        $this->delete($news->photo);
        $this->delete($news->photo_2);
        $this->delete($news->photo_3);

        return $news->delete();
    }

    /* =======================
        PUBLIC FUNCTION
    ======================= */

    public function publicList(Request $request): LengthAwarePaginator
    {
        $query = News::orderBy('publish_date', 'desc');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('publish_date', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('publish_date', $request->tahun);
        }

        return $query->paginate(9)->withQueryString();
    }

    /* =======================
        HELPER METHODS
    ======================= */

    private function upload(?UploadedFile $file): ?string
    {
        return $file ? $file->store('news', 'public') : null;
    }

    private function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}