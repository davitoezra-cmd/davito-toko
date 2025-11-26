@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
<div class="mb-4">
    <h2>{{ $product->name }}</h2>
</div>

<div class="card">
    <div class="card-body">
        <p><strong>Kategori:</strong> {{ $product->category->name ?? '-' }}</p>
        <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        <p><strong>Stok:</strong> {{ $product->stock }}</p>
        <p><strong>Deskripsi:</strong></p>
        <p>{{ $product->description }}</p>

        <div>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
            </form>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
