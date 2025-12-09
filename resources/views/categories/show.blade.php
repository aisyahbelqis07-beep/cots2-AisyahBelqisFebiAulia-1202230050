@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Kategori: {{ $category->name }}</h2>
        <div>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('categories.products.create', $category->id) }}" class="btn btn-primary">Tambah Produk di Kategori Ini</a>
        </div>
    </div>
    
    <div class="card-body">
        <p class="mb-4">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>

        <h3>Daftar Produk</h3>
        <div class="table-responsive" style="margin-top: 1rem;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($category->products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            {{-- Karena pakai shallow resource, edit produk langsung ke products.edit --}}
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-secondary" style="font-size: 0.75rem;">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Belum ada produk di kategori ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
