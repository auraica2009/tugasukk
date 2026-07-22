@extends('layouts.app')

@section('content')
<form action="{{ route('login.process') }}" method="post">
    @csrf
    <input type="email" name="email" id="">
    <br>
    <input type="text" name="password">
    <br>
    <button type="submit">Login</button>
</form>

@endsection