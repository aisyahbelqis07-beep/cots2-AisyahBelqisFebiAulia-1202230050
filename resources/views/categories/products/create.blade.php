@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h2>Tambah Produk: {{ $category->name }}</h2>
            <a href="{{ route('categories.show', $category->id) }}" class="btn btn-secondary">Kembali</a>
        </div>
        
        <div class="card-body">
            <form action="{{ route('categories.products.store', $category->id) }}" method="POST">
                @csrf
                
                {{-- Form Produk Standard --}}
                <div class="form-group">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                 <div class="form-group">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                 <div class="form-group">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control" required>
                </div>

                <button class="btn btn-primary">Simpan Produk</button>
            </form>
        </div>
    </div>
</div>
@endsection
