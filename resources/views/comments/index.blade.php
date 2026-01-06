@extends('layouts.app')
@section('content')
<h1>Halaman Komentar</h1>

<!-- Form Tambah Komentar -->
<div class="card mb-4">
    <div class="card-header">Tambah Komentar</div>
    <div class="card-body">
        <form action="{{ route('comments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ auth()->user()->name }}" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Isi Pesan</label>
                <textarea name="message" id="message" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Komentar</button>
        </form>
        @if($errors->any())
            <div class="alert alert-danger mt-3">{{ $errors->first() }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif
    </div>
</div>

<!-- Daftar Komentar -->
<div class="card">
    <div class="card-header">Daftar Komentar</div>
    <div class="card-body">
        @forelse($comments as $comment)
            <div class="border p-3 mb-3">
                <h5>{{ $comment->name }}</h5>
                <p>{{ $comment->message }}</p>
                <small class="text-muted">Dikirim pada: {{ $comment->created_at->format('d M Y H:i') }}</small>
                <div class="mt-2">
                    @if(auth()->user()->hasRole('staf') && $comment->user_id === auth()->id() || auth()->user()->hasRole('admin'))
                        <a href="{{ route('comments.edit', $comment->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada komentar.</p>
        @endforelse
    </div>
</div>
@endsection
