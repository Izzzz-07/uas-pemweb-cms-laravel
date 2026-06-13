@extends('layouts.public')
@section('content')
<div class="row">
    <div class="col-md-8">
        <h4 class="mb-4">Artikel Terbaru</h4>
        @foreach($artikel as $item)
        <div class="card mb-4 shadow-sm">
            <img src="{{ asset('storage/gambar/' . $item->gambar) }}" class="card-img-top" style="height: 300px; object-fit: cover;" alt="{{ $item->judul }}">
            <div class="card-body">
                <span class="badge bg-primary mb-2">{{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
                <h5 class="card-title">{{ $item->judul }}</h5>
                <p class="text-muted small">Oleh {{ $item->penulis->nama_depan ?? 'Admin' }} | {{ $item->hari_tanggal }}</p>
                <p class="card-text">{{ Str::limit($item->isi, 150) }}</p>
                <a href="{{ route('blog.show', $item->id) }}" class="btn btn-success btn-sm">Baca Selengkapnya -></a>
            </div>
        </div>
        @endforeach
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Kategori Artikel</div>
            <ul class="list-group list-group-flush">
                <a href="{{ route('blog.index') }}" class="list-group-item list-group-item-action {{ !$kategori_aktif ? 'active' : '' }}">Semua Artikel</a>
                @foreach($kategori_widget as $kat)
                <a href="{{ route('blog.index', ['kategori' => $kat->id]) }}" class="list-group-item list-group-item-action {{ $kategori_aktif == $kat->id ? 'active' : '' }}">
                    {{ $kat->nama_kategori }}
                </a>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection