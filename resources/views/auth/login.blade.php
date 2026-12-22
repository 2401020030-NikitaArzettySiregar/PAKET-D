@extends('layouts.app')

@section('isi')
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p>Username: <input name="username"></p>
        <p>Password: <input type="password" name="password"></p>
        <button>Masuk</button>
    </form>
@endsection