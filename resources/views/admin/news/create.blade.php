@extends('layouts.app')

@section('title', 'Tambah Berita')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Tambah Berita</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.news.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- ================= JUDUL ================= --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul</label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       class="form-control @error('title') is-invalid @enderror"
                       placeholder="Masukkan judul berita">

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- ================= DESKRIPSI ================= --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description"
                          rows="6"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Masukkan deskripsi berita">{{ old('description') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- ================= TANGGAL PUBLISH ================= --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Publish</label>
                <input type="date"
                       name="publish_date"
                       value="{{ old('publish_date') }}"
                       class="form-control @error('publish_date') is-invalid @enderror">

                @error('publish_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr class="my-4">

            <h6 class="fw-bold mb-3">Upload Foto Berita</h6>

            <div class="row">

                {{-- FOTO UTAMA --}}
                <div class="col-md-4 mb-4">
                    <label class="form-label fw-semibold">Foto Utama</label>
                    <input type="file"
                           name="photo"
                           class="form-control @error('photo') is-invalid @enderror"
                           onchange="previewImage(event, 'preview1')">

                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <img id="preview1"
                         class="img-fluid rounded shadow-sm mt-3 d-none"
                         style="height:180px; object-fit:cover;">
                </div>

                {{-- FOTO TENGAH 1 --}}
                <div class="col-md-4 mb-4">
                    <label class="form-label fw-semibold">Foto Tengah 1</label>
                    <input type="file"
                           name="photo_2"
                           class="form-control @error('photo_2') is-invalid @enderror"
                           onchange="previewImage(event, 'preview2')">

                    @error('photo_2')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <img id="preview2"
                         class="img-fluid rounded shadow-sm mt-3 d-none"
                         style="height:180px; object-fit:cover;">
                </div>

                {{-- FOTO TENGAH 2 --}}
                <div class="col-md-4 mb-4">
                    <label class="form-label fw-semibold">Foto Tengah 2</label>
                    <input type="file"
                           name="photo_3"
                           class="form-control @error('photo_3') is-invalid @enderror"
                           onchange="previewImage(event, 'preview3')">

                    @error('photo_3')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <img id="preview3"
                         class="img-fluid rounded shadow-sm mt-3 d-none"
                         style="height:180px; object-fit:cover;">
                </div>

            </div>

            {{-- ================= BUTTON ================= --}}
            <div class="d-flex justify-content-between mt-3">

                <a href="{{ route('admin.news.index') }}"
                   class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                <button type="submit"
                        class="btn btn-success">
                    <i class="bi bi-save me-1"></i>
                    Simpan
                </button>

            </div>

        </form>

    </div>
</div>

{{-- ================= SCRIPT PREVIEW ================= --}}
<script>
function previewImage(event, previewId) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById(previewId);
        output.src = reader.result;
        output.classList.remove('d-none');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection