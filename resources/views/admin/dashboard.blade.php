<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard</title>
    <style>
        /* Reset dan base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: Arial, sans-serif;
            overflow-x: hidden;
            background:
                url('assets/welc.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #d1d6f0;
        }

        /* Overlay warna gelap untuk konten lebih terbaca */
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.75);
            z-index: -1;
        }

        /* Navbar */
        nav.navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            background: transparent;
            z-index: 20;
            user-select: none;
        }

        nav .logo {
            font-weight: 900;
            font-size: 1.5rem;
            color: white;
        }

        nav .nav-links {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        nav .nav-links li a {
            color: white;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        nav .nav-links li a:hover {
            color: #a1c4fd;
        }

        .btn-login-nav {
            font-weight: 600;
            border: 1.5px solid white;
            padding: 8px 18px;
            border-radius: 6px;
            background: transparent;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
            color: white;
            text-decoration: none;
            user-select: none;
        }

        .btn-login-nav:hover {
            background-color: white;
            color: #1b2a41;
        }

        /* Wrapper utama */
        .dashboard-wrapper {
            padding: 100px 20px 60px;
            /* Top padding utk navbar */
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Judul dashboard */
        main.dashboard-main h1 {
            font-size: 3rem;
            font-weight: 900;
            color: white;
           text-shadow: 0 3px 6px rgba(0, 0, 0, 0.5);
            margin-bottom: 10px;
            user-select: none;
        }

        main.dashboard-main p {
            font-size: 1.2rem;
            color: #9b9ea5;
            margin-bottom: 50px;
            user-select: none;
        }

        /* Container card */
        .card-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            width: 100%;
            max-width: 900px;
            margin-bottom: 80px;
        }

        /* Card efek glassmorphism */
        .card {
            background: rgba(31, 41, 55, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(10, 25, 44, 0.75);
            padding: 40px 50px;
            width: 320px;
            color: #c8d0f2;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            user-select: none;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 90px rgba(15, 33, 73, 0.9);
        }

        .card h3 {
            font-weight: 900;
            font-size: 2rem;
            color: white;
            text-shadow: 0 0 6px #7289da;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 1rem;
            color: #8895c9;
            margin-bottom: 28px;
        }

        .btn-primary {
            background-color: #304bb0;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 7px 25px #223a7a;
            text-align: center;
            user-select: none;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #223979;
            box-shadow: 0 12px 32px #16265a;
        }

        /* Section komentar */
        .comments-section {
            width: 100%;
            max-width: 1200px;
            margin: 40px auto 0 auto;
            text-align: center;
        }

        .comments-section h2 {
            font-size: 2.5rem;
            font-weight: 900;
            color: white;
            margin-bottom: 40px;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
        }

        .comments-content {
            display: flex;
            justify-content: center;
            gap: 40px;
            align-items: flex-start;
        }

        /* Form komentar dengan glassmorphism */
        .comment-form-card {
            flex: 1 1 400px;
            /* fleksibel, minimum 400px */
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(20, 56, 110, 0.7);
            padding: 35px 40px;
            color: #e1eaff;
            max-width: 450px;
        }

        .card-header {
            font-size: 1.75rem;
            font-weight: 900;
            margin-bottom: 28px;
            color: white;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
            user-select: none;
        }

        .form-label {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: white;
            margin-bottom: 12px;
            user-select: none;
        }

        input.input-group-input,
        textarea.input-group-textarea {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 2.3px solid #ffffff62;
            color: black;
            outline: none;
            padding: 12px 8px;
            margin-bottom: 32px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            resize: vertical;
        }

        input.input-group-input::placeholder,
        textarea.input-group-textarea::placeholder {
            color: #7e8fbc;
        }

        input.input-group-input:focus,
        textarea.input-group-textarea:focus {
            border-color: #7f92e9;
        }

        /* Pesan sukses / error */
        .success-msg,
        .error-msg {
            margin-top: 14px;
            padding: 16px 20px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 14px;
            user-select: text;
            box-shadow: 0 0 13px 2px inset;
        }

        .success-msg {
            background: #2e7a3bcc;
            color: white;
            box-shadow: 0 0 18px 4px #3ec44d inset;
        }

        .error-msg {
            background: #ab2c3333;
            color: #ffbbbb;
            box-shadow: 0 0 18px 4px #b52c2c inset;
        }

        /* Daftar komentar */
        .comments-list-card {
            flex: 2 1 700px;
            /* lebih besar dari form */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 18px;
            box-shadow: 0 12px 45px rgba(25, 51, 92, 0.7);
            padding: 30px 40px;
            max-height: 600px;
            overflow-y: auto;
            color: #d0d8f9;
        }

        .comments-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .comments-list-card .card-header {
            color: white;
            margin-bottom: 32px;
            font-weight: 900;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
        }

        .comment-item {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 18px 22px;
            color: #274060;
            box-shadow: 0 4px 15px rgba(95, 121, 183, 0.25);
        }

        .comment-item h5 {
            margin: 0 0 6px 0;
            font-weight: 900;
            color: #0000007a;
            text-shadow: 0 0 2px #a4b9ed;
        }

        .comment-item p {
            margin: 0 0 10px 0;
            font-size: 1rem;
            line-height: 1.4;
            color: #0000009a;
        }

        .comment-item small.text-muted {
            font-size: 13px;
            color: #0000007a;
            font-weight: 600;
        }

        /* Tombol aksi kecil */
        .comment-actions {
            margin-top: 5px;
        }

        .comment-actions .btn-warning-sm,
        .comment-actions .btn-danger-sm {
            padding: 6px 14px;
            font-size: 14px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            user-select: none;
            font-weight: 700;
            color: white;
            display: inline-block;
            margin-right: 8px;
            transition: background-color 0.3s ease;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.3);
        }

        .btn-warning-sm {
            background-color: #f0ad4e;
        }

        .btn-warning-sm:hover {
            background-color: #d9932f;
        }

        .btn-danger-sm {
            background-color: #d9534f;
        }

        .btn-danger-sm:hover {
            background-color: #b32929;
        }

        @media (max-width: 900px) {

            /* Responsive: susun vertikal di layar kecil */
            .comments-content {
                flex-direction: column;
                align-items: center;
            }

            .comment-form-card,
            .comments-list-card {
                max-width: 90vw;
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .card-container {
                flex-direction: column;
                align-items: center;
            }

            nav.navbar {
                flex-wrap: wrap;
                gap: 12px;
                padding: 18px 20px;
            }

            nav .nav-links {
                justify-content: center;
                gap: 14px;
                width: 100%;
                margin-top: 6px;
            }

            .dashboard-wrapper {
                padding: 120px 12px 40px;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-wrapper">
        <nav class="navbar" role="navigation" aria-label="main navigation">
            <div class="logo">Rexxy</div>
            <ul class="nav-links">
                <li><a href="#home" class="active" aria-current="page">Home</a></li>
                <li><a href="#komentar">Komentar</a></li>
            </ul>
            <a href="{{ route('logout') }}" class="btn-login-nav"
                onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </nav>

        <main id="home" class="dashboard-main" role="main">
            <h1>Admin Dashboard</h1>
            <p>Selamat datang, Admin!</p>

            <div class="card-container" aria-label="dashboard cards">
                <div class="card" role="region" aria-labelledby="todo-title">
                    <h3 id="todo-title">To-Do List</h3>
                    <p>Kelola daftar tugas Anda.</p>
                    <a href="{{ route('dashboard.tasks') }}" class="btn-primary">Akses To-Do List</a>
                </div>
                <div class="card" role="region" aria-labelledby="gallery-title">
                    <h3 id="gallery-title">Galeri Gambar</h3>
                    <p>Upload dan lihat gambar Anda.</p>
                    <a href="{{ route('dashboard.images') }}" class="btn-primary">Akses Galeri</a>
                </div>
            </div>
        </main>

        <!-- Bagian komentar -->
        <section id="comments-section" class="comments-section">
            <h2 id="komentar">Halaman Komentar</h2>

            <div class="comments-content">
                <!-- Form tambah komentar kiri -->
                <div class="comment-form-card">
                    <div class="card-header">Tambah Komentar</div>
                    <form action="{{ route('comments.store') }}" method="POST">
                        @csrf
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" name="name" id="name" class="input-group-input"
                            value="{{ auth()->user()->name }}" required>
                        <label for="message" class="form-label">Isi Pesan</label>
                        <textarea name="message" id="message" class="input-group-textarea" rows="6" required></textarea>
                        <button type="submit" class="btn-primary">Kirim Komentar</button>
                    </form>
                    @if ($errors->any())
                        <div class="error-msg">{{ $errors->first() }}</div>
                    @endif
                    @if (session('success'))
                        <div class="success-msg">{{ session('success') }}</div>
                    @endif
                </div>

                <!-- Daftar komentar kanan -->
                <div class="comments-list-card">
                    <div class="card-header">Daftar Komentar</div>
                    <div class="comments-list">
                        @forelse($comments as $comment)
                            <div class="comment-item">
                                <h5>{{ $comment->name }}</h5>
                                <p>{{ $comment->message }}</p>
                                <small class="text-muted">Dikirim pada:
                                    {{ $comment->created_at->format('d M Y H:i') }}</small>
                                <div class="comment-actions">
                                    @if ((auth()->user()->hasRole('staf') && $comment->user_id === auth()->id()) || auth()->user()->hasRole('admin'))
                                        <a href="{{ route('comments.edit', $comment->id) }}"
                                            class="btn-warning-sm">Edit</a>
                                    @endif
                                </div>
                                <div class="comment-actions">
                                    @if (auth()->user()->hasRole('admin'))
                                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger-sm"
                                                onclick="return confirm('Yakin hapus?')">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-muted" style="color:#a9b9ff;">Belum ada komentar.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>


    </div>
</body>

</html>
