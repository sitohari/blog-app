@extends('layouts.main')

@section('container')
<center><h1>Tentang Saya</h1>
    <h3>{{ $nama }}</h3>
    <p>{{ $email }}</p>
    <img src="img/{{ $image }}" alt="{{ $nama }}" width="200" class="img-thumbnail rounded-circle">
    </center>
@endsection