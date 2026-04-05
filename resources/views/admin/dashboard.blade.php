<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<style>
body{font-family:Arial;background:#f4f6f9}
.container{width:95%;margin:30px auto;background:white;padding:20px;border-radius:10px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd}
th{background:#343a40;color:white}
select{padding:5px}
button{background:#28a745;color:white;border:none;padding:6px 10px;border-radius:5px}
img{width:70px}
</style>
</head>

<body>

<div class="container">

<h2>Dashboard Admin - Pengaduan Sarana</h2>

<table>
<tr>
<th>User</th>
<th>Judul</th>
<th>Lokasi</th>
<th>Foto</th>
<th>Status</th>
<th>Aksi</th>
</tr>

@foreach($pengaduans as $p)
<tr>
<td>{{ $p->user->name }}</td>
<td>{{ $p->judul }}</td>
<td>{{ $p->lokasi }}</td>

<td>
@if($p->foto)
<img src="{{ asset('storage/'.$p->foto) }}">
@endif
</td>

<td>{{ $p->status }}</td>

<td>
<form action="{{ route('admin.status',$p->id) }}" method="POST">
@csrf
<select name="status">
<option value="menunggu">Menunggu</option>
<option value="diproses">Diproses</option>
<option value="selesai">Selesai</option>
</select>
<button>Update</button>
</form>
</td>

</tr>
@endforeach

</table>

</div>

</body>
</html>
