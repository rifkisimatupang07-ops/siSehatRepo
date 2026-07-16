<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Si Sehat Mahasiswa</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        body{
            margin:0;
            font-family:Arial, Helvetica, sans-serif;
            background:linear-gradient(135deg,#0f766e,#2563eb);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .card{
            width:500px;
            background:white;
            border-radius:20px;
            padding:40px;
            text-align:center;
            box-shadow:0 15px 40px rgba(0,0,0,.25);
        }

        h1{
            color:#0f766e;
            margin-bottom:10px;
        }

        p{
            color:#666;
            margin-bottom:35px;
        }

        .btn{
            display:block;
            width:100%;
            padding:14px;
            margin:10px 0;
            border-radius:10px;
            text-decoration:none;
            color:white;
            font-weight:bold;
            transition:.3s;
        }

        .login{
            background:#2563eb;
        }

        .register{
            background:#10b981;
        }

        .admin{
            background:#374151;
        }

        .btn:hover{
            transform:scale(1.03);
        }

        small{
            color:#888;
        }
    </style>

</head>
<body>

<div class="card">

    <h1>🏥 Si Sehat Mahasiswa</h1>

    <p>
        Portal Konsultasi Kesehatan Mental Mahasiswa
        <br>
        <small>
            "Mental Sehat, Prestasi Hebat"
        </small>
    </p>

    <a href="/login" class="btn login">
        Login Mahasiswa
    </a>

    <a href="/register" class="btn register">
        Daftar Akun Baru
    </a>

    <a href="#" class="btn admin">
        Login Admin
    </a>

</div>

</body>
</html>