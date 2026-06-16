@extends('layouts.app')

@section('title','Daftar Peserta')

@section('content')

<div class="card shadow-sm">
<div class="card-body">

<h5 class="fw-bold mb-3">Daftar Peserta</h5>

{{-- ================= RINGKASAN ================= --}}
<div class="mb-3">
    <span class="badge bg-dark">Total: {{ $total }}</span>
    <span class="badge bg-success">Laki-laki: {{ $laki }}</span>
    <span class="badge bg-warning text-dark">Perempuan: {{ $perempuan }}</span>
</div>

{{-- ================= FILTER ================= --}}
<form class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>

            <option value="SMP" {{ request('kategori') == 'SMP' ? 'selected' : '' }}>
                SMP
            </option>

            <option value="SMA" {{ request('kategori') == 'SMA' ? 'selected' : '' }}>
                SMA
            </option>

            <option value="Masyarakat Umum"
                {{ request('kategori') == 'Masyarakat Umum' ? 'selected' : '' }}>
                Masyarakat Umum
            </option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-secondary w-100">Filter</button>
    </div>
</form>

{{-- ================= TABEL ================= --}}
<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
<th>Nama</th>
<th>Agenda</th>
<th>Kategori</th>
<th>JK</th>
<th>Status</th>
<th>KTP</th>
<th width="170">Aksi</th>
</tr>
</thead>

<tbody>
@forelse($participants as $p)
<tr>
<td>{{ $p->nama_lengkap }}</td>
<td>{{ $p->agenda->nama_kegiatan }}</td>
<td>{{ $p->kategori_peserta }}</td>
<td>{{ $p->jenis_kelamin }}</td>

{{-- STATUS --}}
<td>
    @if($p->status == 'pending')
        <span class="badge bg-warning text-dark">Pending</span>
    @elseif($p->status == 'approved')
        <span class="badge bg-success">Approved</span>
    @elseif($p->status == 'rejected')
        <span class="badge bg-danger">Rejected</span>
    @endif
</td>

{{-- KTP --}}
<td>
    <a href="{{ asset('storage/'.$p->ktp) }}" target="_blank">
        Lihat
    </a>
</td>

{{-- AKSI --}}
<td>
    @if($p->status == 'pending')

        <form action="{{ route('participant.approve',$p->id) }}"
              method="POST"
              class="d-inline">
            @csrf
            <button class="btn btn-sm btn-success">
                Approve
            </button>
        </form>

        <form action="{{ route('participant.reject',$p->id) }}"
              method="POST"
              class="d-inline">
            @csrf
            <button class="btn btn-sm btn-danger">
                Reject
            </button>
        </form>

    @else
        <span class="text-muted small">Tidak ada aksi</span>
    @endif
</td>

</tr>
@empty
<tr>
<td colspan="7" class="text-center text-muted">
    Belum ada peserta
</td>
</tr>
@endforelse
</tbody>
</table>

</div>
</div>

@endsection
