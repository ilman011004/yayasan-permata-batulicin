@extends('layouts.app')

@section('title','Data Galeri')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">Data Galeri</h5>

        <a href="{{ route('admin.galleries.create') }}"
           class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Foto
        </a>
    </div>

    <div class="card-body">

        @if($galleries->isEmpty())
            <div class="text-center text-muted py-5">
                <i class="bi bi-images fs-1 d-block mb-3"></i>
                Belum ada foto galeri
            </div>
        @else

        <div class="row g-4">
            @foreach($galleries as $item)
            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="card h-100 shadow-sm border-0">

                    {{-- CONTAINER FOTO --}}
                    <div class="d-flex align-items-center justify-content-center bg-light"
                         style="height:220px;">

                        <img src="{{ asset('storage/'.$item->photo) }}"
                             style="max-height:100%; max-width:100%; object-fit:contain;"
                             alt="Foto Galeri">
                    </div>

                    {{-- BODY --}}
                    <div class="card-body text-center">

                        <small class="text-muted d-block mb-2">
                            {{ $item->agenda?->nama_kegiatan ?? 'Tanpa Agenda' }}
                        </small>

                        <form action="{{ route('admin.galleries.destroy',$item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm w-100">
                                <i class="bi bi-trash me-1"></i>
                                Hapus
                            </button>
                        </form>

                    </div>
                </div>

            </div>
            @endforeach
        </div>

        @endif

    </div>
</div>

@endsection