@extends('layout')

@section('content')
<h3>Edit Produk</h3>
<form action="{{ route('produk.update', $produk['id']) }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label>Nama Produk</label>
    <input type="text" name="nama" class="form-control" value="{{ $produk['nama'] }}" required>
  </div>
  <div class="mb-3">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control" value="{{ $produk['harga'] }}" required>
  </div>
  <div class="mb-3">
    <label>Stok</label>
    <input type="number" name="stok" class="form-control" value="{{ $produk['stok'] }}" required>
  </div>
  <div class="mb-3">
    <label>Gambar</label>
    <input type="file" name="gambar" class="form-control">
    <small>Gambar saat ini: {{ $produk['gambar'] }}</small>
  </div>
  <button type="submit" class="btn btn-primary">Update</button>
  <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
