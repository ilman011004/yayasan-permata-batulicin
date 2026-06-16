@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="card p-4 shadow">
        <h4>Verifikasi Tiket</h4>
        <hr>

        <p><strong>Nama:</strong> {{ $participant->nama_lengkap }}</p>
        <p><strong>Email:</strong> {{ $participant->user->email }}</p>
        <p><strong>Agenda:</strong> {{ $participant->agenda->nama_kegiatan }}</p>
        <p><strong>Status:</strong> {{ strtoupper($participant->status) }}</p>
    </div>
</div>

@endsection
