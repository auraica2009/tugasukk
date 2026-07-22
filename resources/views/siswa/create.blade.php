@extends('layouts.app')

@section('content')
<h2>Tambah Siswa</h2>

<form action="{{ route('siswa.store') }}" method="POST">
    @csrf
    <input type="text" name="nis" placeholder="NIS"><br><br>
    <input type="text" name="nama" placeholder="Nama Siswa"><br><br>
    <input type="text" name="kelamin" placeholder="Jenis Kelamin"><br><br>
    <input type="text" name="agama" placeholder="Agama"><br><br>
    <input type="text" name="alamat" placeholder="Alamat"><br><br>
    <button type="submit">Simpan</button>
</form>

@endsection
