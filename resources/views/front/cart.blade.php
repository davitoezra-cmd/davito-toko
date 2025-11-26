@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Keranjang Belanja</h2>

    @if($carts->isEmpty())
        <div class="alert alert-info" role="alert">
            Keranjang Anda kosong. <a href="{{ route('products.index') }}">Kembali belanja</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carts as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.destroy', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Ringkasan Pesanan</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Harga:</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <button class="btn btn-primary w-100 mt-3">Lanjut Checkout</button>
            </div>
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Lanjut Belanja</a>
    </div>
</div>
@endsection
