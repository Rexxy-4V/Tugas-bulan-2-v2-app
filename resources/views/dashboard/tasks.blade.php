<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>To-Do List</title>
    <style>
        body{
            background: url('/assets/back.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Memastikan gambar memenuhi seluruh layar tanpa distorsi */
            color: #dce9ff;
        }

        .todo-wrapper {
            max-width: 900px;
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

        .card-header {
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 30px;
            color: #ffffff;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        #add-task-form .input-group {
            display: flex;
            gap: 20px;
        }

        #task-title {
            flex-grow: 1;
            padding: 14px 18px;
            font-size: 1.1rem;
            border: none;
            border-bottom: 3px solid #6687c6;
            border-radius: 10px;
            background: transparent;
            color: #ffffff;
            outline: none;
            transition: border-color 0.3s ease;
        }

        #task-title::placeholder {
            color: #d8d8dd;
        }

        #task-title:focus {
            border-color: #a1b9ff;
        }

        #add-task-form button.btn-primary {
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

        #add-task-form button.btn-primary:hover {
            background-color: #2f4d94;
            box-shadow: 0 12px 40px #18336c;
        }

        #task-list {
            list-style: none;
            padding: 0;
            margin: 15;
            max-height: 450px;
            overflow-y: auto;
        }

        #task-list li.list-group-item {
            background: rgba(255 255 255 / 0.18);
            border-radius: 14px;
            padding: 14px 24px;
            margin-bottom: 18px;
            color: #ffffff;
            box-shadow: 0 5px 18px rgba(95, 121, 183, 0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s ease;
        }

        #task-list li.list-group-item:hover {
            background: rgba(255 255 255 / 0.25);
            box-shadow: 0 8px 24px rgba(95, 121, 183, 0.45);
        }

        #task-list li.list-group-item div {
            display: flex;
            align-items: center;
        }

        #task-list input.form-check-input {
            cursor: pointer;
            transform: scale(1.4);
            transition: transform 0.2s ease;
            margin-right: 14px;
        }

        #task-list input.form-check-input:hover {
            transform: scale(1.55);
        }

        #task-list span {
            font-size: 1.2rem;
            color: #ffffff;
            user-select: none;
            transition: color 0.3s ease, text-decoration 0.3s ease;
        }

        #task-list span.text-decoration-line-through {
            text-decoration: line-through;
            color: #1eff00;
        }

        #task-list button.btn-danger {
            background-color: #d9534f;
            border: none;
            font-size: 1rem;
            padding: 8px 18px;
            border-radius: 14px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            box-shadow: 0 3px 14px #962b2b;
        }

        #task-list button.btn-danger:hover {
            background-color: #b32929;
            box-shadow: 0 5px 20px #770000;
        }
    </style>
</head>
<body>
    <div class="todo-wrapper">
        <h1>To-Do List</h1>
        <a href="{{ route('dashboard') }}" class="btn-secondary">Kembali ke Dashboard</a>

        <div class="card">
            <div class="card-header">Daftar Tugas</div>
            <div class="card-body">
                <form id="add-task-form">
                    @csrf
                    <div class="input-group">
                        <input type="text" id="task-title" placeholder="Tambah tugas baru..." required />
                        <button type="submit" class="btn-primary">Tambah</button>
                    </div>
                </form>
                <ul id="task-list" class="list-group"></ul>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function() {
            loadTasks();

            $('#add-task-form').on('submit', function(e) {
                e.preventDefault();
                const title = $('#task-title').val().trim();
                if (!title) return;

                $.post('/api/tasks', {
                    _token: '{{ csrf_token() }}',
                    title: title
                }, function() {
                    $('#task-title').val('');
                    loadTasks();
                });
            });

            $(document).on('click', '.toggle-task', function() {
                $.ajax({
                    url: `/api/tasks/${$(this).data('id')}`,
                    type: 'PATCH',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: loadTasks
                });
            });

            $(document).on('click', '.delete-task', function() {
                if (!confirm('Yakin ingin menghapus tugas ini?')) return;
                $.ajax({
                    url: `/api/tasks/${$(this).data('id')}`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: loadTasks
                });
            });

            function loadTasks() {
                $.get('/api/tasks', function(tasks) {
                    $('#task-list').empty();
                    if (tasks.length === 0) {
                        $('#task-list').append(
                            '<li style="color:#aacaff; text-align:center; padding: 20px;">Tidak ada tugas tersedia.</li>'
                        );
                        return;
                    }
                    tasks.forEach(task => {
                        $('#task-list').append(`
                            <li class="list-group-item">
                                <div>
                                    <input type="checkbox" class="form-check-input toggle-task" data-id="${task.id}" ${task.is_completed ? 'checked' : ''}>
                                    <span class="${task.is_completed ? 'text-decoration-line-through' : ''}">${task.title}</span>
                                </div>
                                <button class="btn-danger delete-task" data-id="${task.id}">Hapus</button>
                            </li>
                        `);
                    });
                });
            }
        });
    </script>
</body>
</html>
