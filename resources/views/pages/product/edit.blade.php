@extends('layouts.master')

@section('content')
<h1>Edit Data Produk</h1>
<hr>
<a href="/product" class="btn btn-secondary mb-3">Kembali ke Daftar Produk</a>

<div class="card">
    <div class="card-header">Form Edit Produk</div>
    <div class="card-body">
        <form action="/product/{{ $product->id_product }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name_product" class="form-control" value="{{ old('name_product', $product->name_product) }}">
                        @error('name_product')
                        <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="mb-3">
                        <label class="form-label">Stok Produk</label>
                        <input type="number" name="stock_product" class="form-control" value="{{ old('stock_product', $product->stock_product) }}">
                        @error('stock_product')
                        <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="mb-3">
                        <label class="form-label">Harga Produk</label>
                        <input type="number" name="price_product" class="form-control" value="{{ old('price_product', $product->price_product) }}">
                        @error('price_product')
                        <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" name="desc_product" rows="10">{{ old('desc_product', $product->desc_product) }}</textarea>
                        <label>Deskripsi Produk</label>
                        @error('desc_product')
                        <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-sm-12 mt-3">
                    <button type="submit" class="btn btn-primary">Update Data</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
