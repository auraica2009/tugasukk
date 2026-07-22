@extends('app')
@section('content')
<h1>Tambah User</h1>
<form action="{{ route('user.store') }}" method="POST">
    @csrf
    <div>
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required>
    </div>
    <div>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>
    </div>
    <div>
        <label for="role">Role:</label>
        <input type="text" name="role" id="role" required>
    </div>
    <button type="submit">Simpan</button>
</form>
@endsection