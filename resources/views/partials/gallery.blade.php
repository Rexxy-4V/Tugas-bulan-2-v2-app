<div class="row">
    @forelse($images as $image)
        <div class="col-md-4 mb-3">
            <div class="card">
                <!-- Ubah ke thumbnail_path untuk menampilkan gambar resized -->
                <img src="{{ $image->thumbnail_path ? Storage::url($image->thumbnail_path) : Storage::url($image->path) }}" ... class="card-img-top" alt="Gambar" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <form action="{{ route('images.destroy', $image->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada gambar. Upload gambar pertama Anda!</p>
    @endforelse
</div>
