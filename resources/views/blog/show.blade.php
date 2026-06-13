@extends('layouts.public')
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <img src="{{ asset('storage/gambar/' . $artikel->gambar) }}" class="card-img-top" style="height: 400px; object-fit: cover;" alt="{{ $artikel->judul }}">
            <div class="card-body">
                <span class="badge bg-primary mb-2">{{ $artikel->kategori->nama_kategori ?? 'Tanpa Kategori' }}</span>
                <h3 class="card-title">{{ $artikel->judul }}</h3>
                <p class="text-muted small">Oleh {{ $artikel->penulis->nama_depan ?? 'Admin' }} | {{ $artikel->hari_tanggal }}</p>
                <hr>
                <div class="card-text" style="white-space: pre-wrap;">{{ $artikel->isi }}</div>
                <a href="{{ route('blog.index') }}" class="btn btn-secondary mt-4">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Artikel Terkait</div>
            <ul class="list-group list-group-flush">
                @forelse($artikel_terkait as $terkait)
                <a href="{{ route('blog.show', $terkait->id) }}" class="list-group-item list-group-item-action">
                    {{ $terkait->judul }}
                </a>
                @empty
                <li class="list-group-item text-muted">Belum ada artikel terkait.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection