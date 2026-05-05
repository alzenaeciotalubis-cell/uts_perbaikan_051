@extends('pasien.layout')

@section('content')

<h3>Data Pasien</h3>

<a href="/pasien/create" class="btn btn-primary mb-3">Tambah Pasien</a>

<table class="table table-bordered">
<tr>
    <th>No RM</th>
    <th>Nama</th>
    <th>JK</th>
    <th>Umur</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->no_rekam_medis }}</td>
    <td>{{ $d->nama_pasien }}</td>
    <td>{{ $d->jenis_kelamin }}</td>
    <td>{{ $d->umur }}</td>
    <td>
        <a href="/pasien/{{ $d->id }}/edit" class="btn btn-warning">Edit</a>

        <form action="/pasien/{{ $d->id }}" method="POST" style="display:inline;"
        onsubmit="return confirm('Yakin hapus?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection
