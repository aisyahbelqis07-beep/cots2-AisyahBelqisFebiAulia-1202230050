@extends('layouts.app')

@section('content')

@if ($message = Session::get('success'))
    <div class="alert alert-success">
        <p style="margin:0;">{{ $message }}</p>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h2>Manajemen Produk</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Produk
        </a>
    </div>
    
    <div class="card-body">
        <!-- Search -->
        <form action="{{ route('products.index') }}" method="GET" class="mb-4">
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="form-control search-input" style="max-width: 300px;">
                <button type="submit" class="btn btn-secondary">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                    <tr>
                        <td>{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</td>
                        <td style="font-weight: 500;">{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            @if($product->stock < 10)
                                <span class="badge badge-low">{{ $product->stock }}</span>
                            @else
                                <span class="badge badge-good">{{ $product->stock }}</span>
                            @endif
                        </td>
                        <td style="color: var(--text-muted); font-size: 0.9em;">
                            {{ Str::limit($product->description, 50) ?: '-' }}
                        </td>
                        <td>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-flex; gap: 0.5rem;" onsubmit="return confirm('Apakah anda yakin ingin menghapus produk ini?');">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Edit</a>
                                
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger-outline" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            Tidak ada produk ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $products->links() }} 
            {{-- Note: Standard Laravel pagination might need custom styling to match perfectly, but function is key here --}}
        </div>
    </div>
</div>
@endsection
