<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pengaduan</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f6f9;
        }

        .container{
            width:90%;
            margin:40px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        th{
            background:#007bff;
            color:white;
        }

        .badge{
            padding:6px 10px;
            border-radius:6px;
            color:white;
        }

        .menunggu{ background:orange; }
        .diproses{ background:#17a2b8; }
        .selesai{ background:green; }

        img{
            width:80px;
            border-radius:6px;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Daftar Pengaduan Saya</h2>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Lokasi</th>
    <th>Foto</th>
    <th>Status</th>
</tr>
</thead>

<tbody>
@foreach($pengaduans as $p)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $p->judul }}</td>
    <td>{{ $p->lokasi }}</td>

    <td>
        @if($p->foto)
            <img src="{{ asset('storage/'.$p->foto) }}">
        @else
            -
        @endif
    </td>

    <td>
        <span class="badge {{ $p->status }}">
            {{ $p->status }}
        </span>
    </td>
</tr>
@endforeach
</tbody>

</table>

</div>

</body>
</html>
