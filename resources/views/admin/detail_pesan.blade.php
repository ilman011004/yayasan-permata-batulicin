@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h4 class="mb-4">Detail Pesan</h4>

    {{-- CARD DETAIL PESAN --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body">

            <div class="mb-3">
                <strong>Nama:</strong><br>
                <span class="text-muted">{{ $pesan->nama }}</span>
            </div>

            <div class="mb-3">
                <strong>Email:</strong><br>
                <span class="text-muted">{{ $pesan->email }}</span>
            </div>

            <div class="mb-3">
                <strong>Pesan:</strong><br>
                <div class="p-3 bg-light rounded-3 mt-2">
                    {{ $pesan->pesan }}
                </div>
            </div>

            <div class="text-muted small">
                Dikirim pada: {{ $pesan->created_at->format('d M Y H:i') }}
            </div>

        </div>
    </div>

    {{-- FORM BALAS PESAN --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <h5 class="mb-3">
                <i class="bi bi-reply"></i> Balas Pesan
            </h5>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.pesan.reply', $pesan->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Balasan Anda</label>
                    <textarea name="balasan"
                              class="form-control"
                              rows="5"
                              required>Halo {{ $pesan->nama }},

Terima kasih telah menghubungi Yayasan Permata Batulicin.

</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.pesan') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-send"></i> Kirim Balasan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection