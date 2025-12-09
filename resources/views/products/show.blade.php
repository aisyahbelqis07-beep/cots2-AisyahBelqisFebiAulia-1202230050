@extends('layouts.app')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <div class="card-header">
            <h2>Detail Produk</h2>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        
        <div class="card-body">
            <div class="mb-4">
                <label class="form-label">Nama</label>
                <div style="font-size: 1.1em; font-weight: 500;">{{ $product->name }}</div>
            </div>

            <div class="flex gap-4 mb-4">
                <div class="w-full">
                    <label class="form-label">Harga</label>
                    <div style="font-size: 1.1em;">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
                <div class="w-full">
                    <label class="form-label">Stok</label>
                    <div>
                        @if($product->stock < 10)
                            <span class="badge badge-low">{{ $product->stock }}</span>
                        @else
                            <span class="badge badge-good">{{ $product->stock }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi</label>
                <div style="color: var(--text-muted); white-space: pre-wrap;">{{ $product->description ?: 'Tidak ada deskripsi.' }}</div>
            </div>
            
             <div class="mb-4">
                <label class="form-label">Dibuat Pada</label>
                <div style="color: var(--text-muted); font-size: 0.9em;">{{ $product->created_at->format('d M Y, H:i') }}</div>
            </div>

            <div style="margin-top: 2rem; border-top: 1px solid var(--border-color); padding-top: 1rem; display: flex; gap: 1rem;">
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">Edit Produk</a>
                
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline">Hapus Produk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
