<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Galeri Gambar</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('/assets/welc.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #dce9ff;
        }

        .gallery-wrapper {
            max-width: 1000px;
            margin: 60px auto 80px;
            background: rgba(255 255 255 / 0.1);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(10, 33, 70, 0.7);
            padding: 40px 50px;
        }

        h1 {
            font-size: 2.8rem;
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 30px;
            text-shadow: 0 0 8px #7997c1;
            text-align: center;
        }

        .btn {
            margin: 5px ;
            background-color: #f33d3d;
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
        }

        .btn:hover {
            background-color: #ff0000;
            transition: background-color 0.3s ease;
            box-shadow: 0 4px 12px #aa0000;
        }

        .btn-secondary {
            background-color: #2f4a8b;
            border: none;
            color: white;
            padding: 12px 22px;
            border-radius: 12px;
            box-shadow: 0 8px 26px #21386a;
            cursor: pointer;
            font-weight: 700;
            transition: background-color 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 40px;
        }

        .btn-secondary:hover {
            background-color: #1e2e59;
        }

        .card {
            background: rgba(255 255 255 / 0.15);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 20px;
            box-shadow: 0 12px 50px rgba(20, 56, 110, 0.8);
            padding: 35px 45px;
            color: #e1eaff;
            margin-bottom: 40px;
        }

        .card-header {
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 30px;
            color: #ffffff;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 10px;
            user-select: none;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-bottom: 3px solid #6687c6;
            border-radius: 10px;
            background: transparent;
            color: #f3f3f3;
            outline: none;
            transition: border-color 0.3s ease;
            font-size: 1rem;
        }

        .form-control::placeholder {
            color: #8aa4db;
        }

        .form-control:focus {
            border-color: #a1b9ff;
        }

        .btn-primary {
            background-color: #3960bb;
            border: none;
            color: white;
            padding: 14px 28px;
            border-radius: 16px;
            font-weight: 800;
            font-size: 1.1rem;
            cursor: pointer;
            user-select: none;
            box-shadow: 0 8px 28px #264e9c;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2f4d94;
            box-shadow: 0 12px 40px #18336c;
        }

        .alert {
            margin-top: 15px;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            user-select: text;
            font-weight: 700;
        }

        .alert-danger {
            background-color: #b8313133;
            color: #ffd4d4;
            box-shadow: 0 0 18px 3px #b83131 inset;
        }

        .alert-success {
            background-color: #3b961fcc;
            color: white;
            box-shadow: 0 0 18px 3px #4db64d inset;
        }

        /* Grid untuk galeri gambar berurutan */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .gallery-item {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(95, 121, 183, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(95, 121, 183, 0.45);
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .gallery-item .image-info {
            padding: 12px 16px;
            color: #000000;
            font-size: 0.9rem;
            text-align: center;
        }

        .gallery-item .image-info small {
            color: #000000;
        }

        /* Responsivitas */
        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
            }
            .gallery-wrapper {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="gallery-wrapper">
        <h1>Galeri Gambar</h1>
        <a href="{{ route('dashboard') }}" class="btn-secondary">Kembali ke Dashboard</a>

        <!-- Form Upload Gambar -->
        <div class="card">
            <div class="card-header">Upload Gambar (Maksimal 5)</div>
            <div class="card-body">
                <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label for="images" class="form-label">Pilih Gambar (JPEG, PNG, JPG, GIF - Maks 2MB per gambar)</label>
                    <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*">
                    <button type="submit" class="btn-primary" style="margin-top: 20px;">Upload</button>
                </form>
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
            </div>
        </div>

        <!-- Galeri Gambar -->
        <div class="card">
            <div class="card-header">Galeri Gambar Anda</div>
            <div class="card-body">
                <div class="gallery-grid">
                    @forelse($images ?? [] as $image)
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $image->path) }}" alt="Gambar {{ $image->id }}">
                            <div class="image-info">
                                <small>Uploaded: {{ $image->created_at->format('d M Y') }}</small>
                                <form action="{{ route('images.destroy', $image->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn">Hapus</button>
                    </form>
                            </div>
                        </div>
                    @empty
                        <p style="color:#aacaff; text-align:center; padding: 20px; grid-column: 1 / -1;">Belum ada gambar di galeri.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript untuk interaksi tambahan (opsional, misal modal preview) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function() {
            // Klik gambar untuk preview (opsional)
            $('.gallery-item img').on('click', function() {
                const src = $(this).attr('src');
                // Bisa tambahkan modal preview di sini jika diperlukan
                alert('Preview gambar: ' + src);
            });
        });
    </script>
</body>
</html>
