@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Dashboard Admin</h2>
    </div>
    
    <div class="card-body">
        <div class="alert alert-success">
            Selamat datang, <strong>{{ session('username') }}</strong>! Anda login sebagai <strong>{{ session('role') }}</strong>.
        </div>

        <p class="mb-4">Halaman ini hanya dapat diakses oleh pengguna dengan role <code>admin</code>.</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
            <div class="card" style="box-shadow: none; border: 1px solid var(--border-color); margin: 0;">
                <div class="card-body" style="text-align: center;">
                    <h3 style="margin-bottom: 0.5rem;">Cek Produk</h3>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Kelola data produk toko.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Ke Produk</a>
                </div>
            </div>
            
            <!-- Placeholder for other admin features -->
             <div class="card" style="box-shadow: none; border: 1px dashed var(--border-color); margin: 0; background: transparent;">
                <div class="card-body" style="text-align: center; color: var(--text-muted);">
                    <h3>Fitur Lain</h3>
                    <p>Segera hadir...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
