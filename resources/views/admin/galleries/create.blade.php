@extends('layouts.app')

@section('title','Tambah Foto')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5>Tambah Foto Galeri</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.galleries.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Agenda (Optional)</label>
                <select name="agenda_id" class="form-control">
                    <option value="">-- Tanpa Agenda --</option>
                    @foreach($agendas as $agenda)
                        <option value="{{ $agenda->id }}">
                            {{ $agenda->nama_kegiatan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Judul Foto</label>
                <input type="text" name="title" class="form-control">
            </div>

            <div class="mb-3">
                <label>Upload Foto</label>
                <input type="file" name="photo" class="form-control">
            </div>

            <button class="btn btn-success">Simpan</button>
        </form>
    </div>
</div>

@endsection