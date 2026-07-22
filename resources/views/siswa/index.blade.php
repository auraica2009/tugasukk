@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Siswa</h5>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm">+ Tambah Siswa</a>
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

    <table class="table table-striped table-bordered">
        <thead clalss="table-dark">
            <tr>
               <th>No</th>
               <th>NIS</th>
               <th>Nama</th>
               <th>kelamin</th>
               <th>agama</th>
               <th>alamat</th>
               <th>foto</th>
            </tr>
        </thead>
        <tbody>
               @forelse($siswa as $s)
            <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $s->nis }}</td>
               <td>{{ $s->nama }}</td>
               <td>{{ $s->kelamin }}</td>
               <td>{{ $s->agama }}</td>
               <td>{{ $s->alamat }}</td>
               <td>{{ $s->foto }}</td>
               <td>
                   <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-warning 
                   btn-sm">Edit</a>
                   <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" 
                   class="d-inline">
                       @csrf
                       @method('DELETE')
                       <button onclick="return confirm('yakin hapus data ini?')"
                       class="btn btn-danger btn-sm">Hapus</button>
                   </form>
                </td>
            </tr>
            @empty
            <tr>
               <td colspan="5" class="text-center">Belum ada data</td>
            </tr>
            @endforelse
            </tbody>
       </table>
    </div>
</div>
@endsection


