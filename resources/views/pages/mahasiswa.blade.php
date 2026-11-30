@extends('layouts.master')

@section('content')
    <h2>Daftar Mahasiswa</h2>
    <hr>
    <ul>
        @foreach ($mahasiswa as $mhs)
            <li>{{ $mhs }}</li>
        @endforeach
    </ul>
@endsection