@extends('layouts.admin')

@section('title', 'Detail Kategori')

@section('content')
<div class="mb-4">
    <h2>{{ $category->name }}</h2>
</div>

<div class="card">
    <div class="card-body">
        <p><strong>Deskripsi:</strong></p>
        <p>{{ $category->description ?? '-' }}</p>

        <div>
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
            </form>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
