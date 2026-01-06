<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Komentar</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('/assets/welc.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #dce9ff;
        }

        .edit-wrapper {
            max-width: 800px;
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
        }

        .card-body {
            padding: 0;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.5);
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
            color: #000000;
            outline: none;
            transition: border-color 0.3s ease;
            font-size: 1rem;
            margin-bottom: 20px;
        }

        .form-control::placeholder {
            color: #e6e6e6;
        }

        .form-control:focus {
            border-color: #a1b9ff;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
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
            margin-right: 15px;
        }

        .btn-primary:hover {
            background-color: #2f4d94;
            box-shadow: 0 12px 40px #18336c;
        }

        .btn-secondary-inline {
            background-color: #2f4a8b;
            border: none;
            color: white;
            padding: 14px 28px;
            border-radius: 16px;
            font-weight: 800;
            font-size: 1.1rem;
            cursor: pointer;
            user-select: none;
            box-shadow: 0 8px 28px #21386a;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary-inline:hover {
            background-color: #1e2e59;
            box-shadow: 0 12px 40px #18336c;
        }

        .alert {
            margin-top: 20px;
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

        /* Responsivitas */
        @media (max-width: 768px) {
            .edit-wrapper {
                padding: 30px 20px;
            }
            .btn-primary, .btn-secondary-inline {
                display: block;
                width: 100%;
                margin-bottom: 10px;
                margin-right: 0;
            }
        }
    </style>
</head>
<body>
    <div class="edit-wrapper">
        <h1>Edit Komentar</h1>
        <a href="{{ route('dashboard') }}" class="btn-secondary">Kembali ke Dashboard</a>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $comment->name }}" required>

                    <label for="message" class="form-label">Isi Pesan</label>
                    <textarea name="message" id="message" class="form-control" rows="3" required>{{ $comment->message }}</textarea>

                    <a href="{{ route('dashboard') }}"><button type="submit" class="btn-primary">Update Komentar</button></a>
                    <a href="{{ route('dashboard') }}" class="btn-secondary-inline">Kembali</a>
                </form>
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
