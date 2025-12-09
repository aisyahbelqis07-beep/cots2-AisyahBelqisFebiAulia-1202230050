@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Kategori Produk</h2>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
    </div>
    
    <div class="card-body">
         @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="font-weight: bold;">
                            <a href="{{ route('categories.show', $category->id) }}" style="text-decoration: none; color: inherit;">
                                {{ $category->name }}
                            </a>
                        </td>
                        <td>{{ $category->description ?? '-' }}</td>
                        <td><span class="badge badge-good">{{ $category->products_count }} Produk</span></td>
                        <td>
                             <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline-flex; gap: 0.5rem;" onsubmit="return confirm('Hapus kategori ini?');">
                                <a href="{{ route('categories.show', $category->id) }}" class="btn btn-secondary" style="font-size: 0.75rem;">Lihat Produk</a>
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-secondary" style="font-size: 0.75rem;">Edit</a>
                                @csrf @method('DELETE')
                                <button class="btn btn-danger-outline" style="font-size: 0.75rem;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada kategori.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
