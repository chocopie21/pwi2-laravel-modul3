@extends('layouts.master')

@section('content')
<h1>Daftar Kategori</h1>
<hr>

@if (session('message'))
<div class="alert alert-success">{{ session('message') }}</div>
@endif

<div class="card">
    <div class="card-header">
        Kategori Kami
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_kategori as $item)
                <tr>
                    <th scope="row">{{ ($data_kategori->perPage() * ($data_kategori->currentPage() - 1)) + $loop->iteration }}</th>
                    <td>{{ $item->category_name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        <a href="/category/{{ $item->id_category }}/edit" class="btn btn-warning">Edit</a>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapusKategori{{ $item->id_category }}">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div>
            {{ $data_kategori->links('pagination::bootstrap-5') }}
            Halaman : {{ $data_kategori->currentPage() }} <br>
            Jumlah Data : {{ $data_kategori->total() }} <br>
            Data Per Halaman : {{ $data_kategori->perPage() }}
        </div>
    </div>
</div>
@endsection
