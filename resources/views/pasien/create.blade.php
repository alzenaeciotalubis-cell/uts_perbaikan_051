@extends('pasien.layout')

@section('content')

<h3>Tambah Pasien</h3>

<form action="/pasien" method="POST">
@csrf

<input type="text" name="no_rekam_medis" class="form-control mb-2" placeholder="No RM">
<input type="text" name="nama_pasien" class="form-control mb-2" placeholder="Nama">
<input type="text" name="jenis_kelamin" class="form-control mb-2" placeholder="Jenis Kelamin">
<input type="number" name="umur" class="form-control mb-2" placeholder="Umur">

<button class="btn btn-success">Simpan</button>

</form>

@endsection
