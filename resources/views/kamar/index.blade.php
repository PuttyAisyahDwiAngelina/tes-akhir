<h2>Data Kamar</h2>

<a href="{{ route('kamar.create') }}">Tambah Kamar</a>

<table border="1">
<tr>
    <th>No</th>
    <th>No Kamar</th>
    <th>Nama</th>
    <th>Lantai</th>
    <th>Foto</th>
    <th>Harga</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@foreach($kamars as $kamar)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $kamar->no_kamar }}</td>
<td>{{ $kamar->nama_kamar }}</td>
<td>{{ $kamar->lantai_kamar }}</td>
<td>
<img src="/foto_kamar/{{ $kamar->foto_kamar }}" width="80">
</td>
<td>{{ $kamar->harga_kamar }}</td>
<td>{{ $kamar->status_kamar }}</td>
<td>
<a href="{{ route('kamar.edit',$kamar->id) }}">Edit</a>

<form action="{{ route('kamar.destroy',$kamar->id) }}" method="POST">
@csrf
@method('DELETE')
<button type="submit">Hapus</button>
</form>

</td>
</tr>
@endforeach

</table>