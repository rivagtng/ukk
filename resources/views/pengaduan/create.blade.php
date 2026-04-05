<!DOCTYPE html>
<html>
<head>
    <title>Form Pengaduan</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
        }

        .container{
            width:500px;
            margin:50px auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-top:8px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:6px;
        }

        button{
            background:#007bff;
            color:white;
            border:none;
            padding:12px;
            width:100%;
            border-radius:6px;
            cursor:pointer;
        }

        button:hover{
            background:#0056b3;
        }

        .success{
            background:#d4edda;
            padding:10px;
            margin-bottom:15px;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Pengaduan Sarana Sekolah</h2>

@if(session('success'))
<div class="success">
    {{ session('success') }}
</div>
@endif

<form action="/pengaduan" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Judul</label>
    <input type="text" name="judul" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" required></textarea>

    <label>Lokasi</label>
    <input type="text" name="lokasi" required>

    <label>Foto (Opsional)</label>
    <input type="file" name="foto">

    <button type="submit">Kirim Pengaduan</button>

</form>

</div>

</body>
</html>
