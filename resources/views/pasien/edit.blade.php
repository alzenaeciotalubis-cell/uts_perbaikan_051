@extends('pasien.layout')

@section('content')

<h3>Edit Pasien</h3>

<form action="/pasien/{{ $data->id }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="no_rekam_medis" value="{{ $data->no_rekam_medis }}" class="form-control mb-2">
<input type="text" name="nama_pasien" value="{{ $data->nama_pasien }}" class="form-control mb-2">
<input type="text" name="jenis_kelamin" value="{{ $data->jenis_kelamin }}" class="form-control mb-2">
<input type="number" name="umur" value="{{ $data->umur }}" class="form-control mb-2">

<button class="btn btn-primary">Update</button>

</form>

@endsection
