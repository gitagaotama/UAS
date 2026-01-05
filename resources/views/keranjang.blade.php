@extends('layout')

@section('content')
<h3>Keranjang Belanja</h3>

@if(empty($keranjang))
  <p>Keranjang masih kosong.</p>
  <a href="{{ route('produk.index') }}" class="btn btn-primary">Lihat Produk</a>
@else
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Gambar</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @php $grandTotal = 0; @endphp
      @foreach ($keranjang as $item)
        @php $total = $item['harga'] * $item['qty']; $grandTotal += $total; @endphp
        <tr>
          <td><img src="{{ asset('images/' . $item['gambar']) }}" width="70"></td>
          <td>{{ $item['nama'] }}</td>
          <td>Rp {{ number_format($item['harga']) }}</td>
          <td>{{ $item['qty'] }}</td>
          <td>Rp {{ number_format($total) }}</td>
          <td><a href="{{ route('keranjang.remove', $item['id']) }}" class="btn btn-danger btn-sm">Hapus</a></td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <h5 class="text-end">Total Keseluruhan: <strong>Rp {{ number_format($grandTotal) }}</strong></h5>

  <div class="d-flex justify-content-end mt-3">
    <a href="{{ route('keranjang.checkout') }}" class="btn btn-success">Checkout</a>
  </div>
@endif
@endsection
