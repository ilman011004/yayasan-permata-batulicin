@extends('layouts.app')

@section('title','Tambah Agenda')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-plus-circle me-2"></i> Tambah Agenda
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

        <form action="{{ route('admin.agenda.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan"
                       class="form-control"
                       value="{{ old('nama_kegiatan') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Batulicin Community Center">Batulicin Community Center</option>
                    <option value="Pendidikan">Pendidikan</option>
                    <option value="Lingkungan">Lingkungan</option>
                    <option value="UMKM Komunitas">UMKM Komunitas</option>
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai"
                           class="form-control"
                           value="{{ old('tanggal_mulai') }}"
                           required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai"
                           class="form-control"
                           value="{{ old('tanggal_selesai') }}"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Agenda</label>
                <input type="file" name="foto"
                       class="form-control"
                       accept="image/*"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi"
                          class="form-control"
                          rows="5"
                          required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.agenda.index') }}"
                   class="btn btn-secondary me-2">
                    Kembali
                </a>
                <button class="btn btn-success">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
