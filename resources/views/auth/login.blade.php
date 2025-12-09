@extends('layouts.app')

@section('content')
<div style="max-width: 400px; margin: 4rem auto;">
    <div class="card">
        <div class="card-header" style="justify-content: center;">
            <h2>Login</h2>
        </div>
        
        <div class="card-body">
            @if(session('error'))
                <div class="alert" style="background-color: #fee2e2; color: #991b1b; border-color: #fca5a5; border-left: 4px solid #ef4444;">
                    {{ session('error') }}
                </div>
            @endif
            
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required autofocus placeholder="admin / user">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required placeholder="admin123 / user123">
                </div>

                <button type="submit" class="btn btn-primary w-full" style="width: 100%;">Masuk</button>
            </form>
            
            <div style="margin-top: 1.5rem; text-align: center; font-size: 0.9em; color: var(--text-muted);">
                <p>Gunakan akun demo:</p>
                <ul style="list-style: none; padding: 0;">
                    <li>Admin: <code>admin</code> / <code>admin123</code></li>
                    <li>User: <code>user</code> / <code>user123</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
