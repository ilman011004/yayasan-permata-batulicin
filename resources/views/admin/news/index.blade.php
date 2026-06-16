@extends('layouts.app')

@section('title', 'Data Berita')

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Data Berita</h5>

        <a href="{{ route('admin.news.create') }}"
           class="btn btn-success btn-sm px-3">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Berita
        </a>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table align-middle modern-table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Foto</th>
                        <th width="20%">Judul</th>
                        <th>Deskripsi</th>
                        <th width="15%">Publish</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($news as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            @if($item->photo)
                                <img src="{{ asset('storage/' . $item->photo) }}"
                                     class="news-thumb">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="fw-semibold">
                            {{ $item->title }}
                        </td>

                        <td class="text-muted">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->description), 90) }}
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ \Carbon\Carbon::parse($item->publish_date)->format('d M Y') }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <button class="btn btn-outline-primary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#previewModal{{ $item->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>

                                <a href="{{ route('admin.news.edit', $item->id) }}"
                                   class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.news.destroy', $item->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus berita ini?')"
                                            class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            Belum ada data berita
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- ================= MODALS ================= --}}
@foreach($news as $item)
<div class="modal fade"
     id="previewModal{{ $item->id }}"
     tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">

            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold">
                    {{ $item->title }}
                </h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                @if($item->photo)
                    <img src="{{ asset('storage/' . $item->photo) }}"
                         class="img-fluid rounded mb-4">
                @endif

                <p class="text-muted small mb-3">
                    Publish:
                    {{ \Carbon\Carbon::parse($item->publish_date)->format('d M Y') }}
                </p>

                <div class="news-content">
                    {!! nl2br(e($item->description)) !!}
                </div>

            </div>

        </div>
    </div>
</div>
@endforeach


<style>

/* ================= TABLE STYLE ================= */
.modern-table thead {
    background: #f8f9fa;
}

.modern-table thead th {
    font-weight: 600;
    font-size: 14px;
    color: #555;
    border-bottom: 1px solid #e9ecef;
}

.modern-table tbody tr {
    transition: 0.2s ease;
}

.modern-table tbody tr:hover {
    background: #f9fafb;
}

/* ================= THUMBNAIL ================= */
.news-thumb {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}

/* ================= MODAL CONTENT ================= */
.news-content {
    line-height: 1.7;
    color: #444;
    font-size: 14px;
}

</style>

@endsection