@extends('layouts.app')

@section('title','Kelola Agenda')

@section('content')

<div class="card shadow-sm">

    {{-- HEADER --}}
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-calendar-event me-2"></i> Kelola Agenda
        </h5>

        <a href="{{ route('admin.agenda.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Tambah Agenda
        </a>
    </div>

    {{-- BODY --}}
    <div class="card-body p-0">

        <table class="table table-hover table-bordered mb-0 align-middle">
            <thead class="table-light">
                <tr class="text-center">
                    <th width="5%">No</th>
                    <th>Nama Kegiatan</th>
                    <th width="18%">Kategori</th>
                    <th width="22%">Periode</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($agendas as $agenda)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        <strong>{{ $agenda->nama_kegiatan }}</strong>
                    </td>

                    <td class="text-center">
                        @php
                            $badge = match($agenda->kategori) {
                                'Batulicin Community Center' => 'primary',
                                'Pendidikan' => 'success',
                                'Lingkungan' => 'warning',
                                'UMKM Komunitas' => 'info',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $badge }}">
                            {{ $agenda->kategori }}
                        </span>
                    </td>

                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d M Y') }}
                        <br>
                        <small class="text-muted">
                            s/d {{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->format('d M Y') }}
                        </small>
                    </td>

                    <td class="text-center">
                        <a href="{{ route('admin.agenda.edit', $agenda) }}"
                           class="btn btn-sm btn-warning me-1">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- DELETE (FILE TERPISAH) --}}
                        @include('admin.agenda.delete', ['agenda' => $agenda])
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                        Belum ada agenda yang dibuat
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

@endsection
