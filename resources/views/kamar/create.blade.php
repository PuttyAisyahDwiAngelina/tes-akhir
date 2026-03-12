<h2>Tambah Kamar</h2>

<form action="{{ route('kamar.store') }}" method="POST" enctype="multipart/form-data">
@csrf

No Kamar
<input type="text" name="no_kamar"><br>

Nama Kamar
<input type="text" name="nama_kamar"><br>

Lantai
<input type="number" name="lantai_kamar"><br>

Foto
<input type="file" name="foto_kamar"><br>

Harga
<input type="number" name="harga_kamar"><br>

Status
<select name="status_kamar">
<option value="Kosong">Kosong</option>
<option value="Terisi">Terisi</option>
</select>

<button type="submit">Simpan</button>

</form>