@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Inbox Pesan</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach($pesan as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->email }}</td>

                <td>
                    @if($p->dibaca)
                        <span class="badge bg-success">Dibaca</span>
                    @else
                        <span class="badge bg-warning">Baru</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.pesan.detail',$p->id) }}" class="btn btn-sm btn-primary">
                        Lihat
                    </a>

                    <form action="{{ route('admin.pesan.hapus',$p->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

</div>
@endsection