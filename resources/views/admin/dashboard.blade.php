@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1>Admin Dashboard</h1>
            <p class="text-muted">Selamat datang, {{ Auth::user()->name }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Produk</h5>
                    <h2>{{ $total_products }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Kategori</h5>
                    <h2>{{ $total_categories }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Customer</h5>
                    <h2>{{ $total_users }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Admin</h5>
                    <h2>{{ $total_admins }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Menu Admin</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Kelola Produk</a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-info">Kelola Kategori</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
