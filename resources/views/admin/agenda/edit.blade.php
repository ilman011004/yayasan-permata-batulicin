@extends('layouts.app')

@section('title','Edit Agenda')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-pencil-square me-2"></i> Edit Agenda
        </h5>
    </div>

    <div class="card-body">

        {{-- ERROR VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.agenda.update', $agenda) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan"
                       class="form-control"
                       value="{{ old('nama_kegiatan', $agenda->nama_kegiatan) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="kategori" class="form-select" required>
                    @foreach([
                        'Batulicin Community Center',
                        'Pendidikan',
                        'Lingkungan',
                        'UMKM Komunitas'
                    ] as $kat)
                        <option value="{{ $kat }}"
                            {{ $agenda->kategori == $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai"
                           class="form-control"
                           value="{{ $agenda->tanggal_mulai }}"
                           required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai"
                           class="form-control"
                           value="{{ $agenda->tanggal_selesai }}"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Saat Ini</label><br>
                <img src="{{ asset('storage/'.$agenda->foto) }}"
                     class="img-thumbnail mb-2"
                     width="200">
                <input type="file" name="foto"
                       class="form-control mt-2">
                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="5"
                          required>{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.agenda.index') }}"
                   class="btn btn-secondary me-2">
                    Kembali
                </a>
                <button class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Update
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
