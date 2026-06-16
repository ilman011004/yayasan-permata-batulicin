@extends('layouts.public')

@section('title', $news->title)

@section('content')

<section class="py-5 mt-5">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="card border-0 shadow-sm detail-card">

                    {{-- FOTO UTAMA --}}
                    @if($news->photo)
                        <div class="detail-img-wrapper">
                            <img src="{{ asset('storage/'.$news->photo) }}"
                                 alt="{{ $news->title }}"
                                 class="detail-img">
                        </div>
                    @endif

                    <div class="card-body p-4 p-md-5">

                        {{-- TANGGAL --}}
                        <p class="text-muted small mb-2">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ \Carbon\Carbon::parse($news->publish_date ?? $news->created_at)->format('d M Y') }}
                        </p>

                        {{-- JUDUL --}}
                        <h2 class="fw-bold mb-4">
                            {{ $news->title }}
                        </h2>

                        <hr class="mb-4">

                        {{-- DESKRIPSI PART 1 --}}
                        @php
                            $paragraphs = explode("\n", $news->description);
                            $half = ceil(count($paragraphs) / 2);
                        @endphp

                        <div class="news-content">

                            {{-- BAGIAN ATAS --}}
                            @foreach(array_slice($paragraphs, 0, $half) as $text)
                                <p>{{ $text }}</p>
                            @endforeach

                            {{-- FOTO TENGAH --}}
                            @if($news->photo_2 || $news->photo_3)
                                <div class="row my-4 g-3">
                                    @if($news->photo_2)
                                        <div class="col-md-6">
                                            <img src="{{ asset('storage/'.$news->photo_2) }}"
                                                 class="img-fluid rounded detail-middle-img">
                                        </div>
                                    @endif

                                    @if($news->photo_3)
                                        <div class="col-md-6">
                                            <img src="{{ asset('storage/'.$news->photo_3) }}"
                                                 class="img-fluid rounded detail-middle-img">
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- BAGIAN BAWAH --}}
                            @foreach(array_slice($paragraphs, $half) as $text)
                                <p>{{ $text }}</p>
                            @endforeach

                        </div>

                        {{-- BUTTON KEMBALI --}}
                        <div class="mt-5">
                            <a href="{{ route('berita') }}"
                               class="btn btn-outline-success px-4">
                                ← Kembali ke Berita
                            </a>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</section>


<style>

.detail-card {
    border-radius: 18px;
    overflow: hidden;
}

.detail-img-wrapper {
    max-height: 420px;
    overflow: hidden;
}

.detail-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.detail-middle-img {
    height: 250px;
    object-fit: cover;
    width: 100%;
}

.news-content {
    font-size: 16px;
    line-height: 1.9;
    color: #444;
}

.news-content p {
    margin-bottom: 1rem;
}

</style>

@endsection