@extends('layout')

@section('content')
<div class="d-flex justify-content-between mb-3 align-items-center">
  <h3>Daftar Produk</h3>
  <form action="{{ route('produk.search') }}" method="GET" class="d-flex">
    <input type="text" name="q" class="form-control me-2" placeholder="Cari produk..." value="{{ $keyword ?? '' }}">
    <button class="btn btn-outline-primary">Cari</button>
  </form>
</div>

<a href="{{ route('keranjang.index') }}" class="btn btn-success mb-3">🛒 Lihat Keranjang</a>
<a href="{{ route('produk.create') }}" class="btn btn-primary mb-3 float-end">Tambah Produk</a>

<div class="row">
  @forelse ($produk as $p)
    <div class="col-md-4 mb-3">
      <div class="card h-100 shadow-sm">
        <img src="{{ asset('images/' . $p['gambar']) }}" class="card-img-top" height="250" style="object-fit:cover;">
        <div class="card-body">
          <h5>{{ $p['nama'] }}</h5>
          <p class="text-muted">Rp {{ number_format($p['harga']) }}</p>
          <p>Stok: {{ $p['stok'] }}</p>
          <div class="d-flex justify-content-between">
            <a href="{{ route('keranjang.add', $p['id']) }}" class="btn btn-success btn-sm">+ Keranjang</a>
            <a href="{{ route('produk.edit', $p['id']) }}" class="btn btn-warning btn-sm">Edit</a>
            <a href="{{ route('produk.destroy', $p['id']) }}" class="btn btn-danger btn-sm" onclick="return confirm('Hapus produk ini?')">Hapus</a>
          </div>
        </div>
      </div>
    </div>
  @empty
    <p>Tidak ada produk ditemukan.</p>
  @endforelse
</div>
@endsection
