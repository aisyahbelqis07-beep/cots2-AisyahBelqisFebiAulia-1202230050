<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Store - Premium Product Management</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:wght@400;500;700&family=Lora:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette: Academic Teal & Warm Paper */
            --primary: #0f766e; /* Teal 700 */
            --primary-hover: #115e59;
            --accent: #d97706; /* Amber 600 */
            
            --bg-body: #fdfbf7; /* Warm paper-like white */
            --bg-card: #ffffff;
            --bg-nav: #ffffff;
            
            --text-main: #1c1917; /* Warm gray 900 */
            --text-muted: #57534e; /* Warm gray 500 */
            --border-color: #e7e5e4; /* Warm gray 200 */
            
            --danger: #be123c; /* Rose 700 */
            --success: #059669; /* Emerald 600 */
            
            /* Sizing */
            --radius-sm: 4px;
            --radius-md: 6px;
            
            /* Shadows - Subtle & Grounded */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-card: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Karla', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 24px 24px; /* subtle dot pattern */
        }

        h1, h2, h3, h4, h5, h6, .brand {
            font-family: 'Lora', serif;
            color: var(--text-main);
        }

        /* Navbar */
        .navbar {
            background: var(--bg-nav);
            border-bottom: 2px solid var(--primary); /* Solid accent line */
            padding: 0;
            box-shadow: var(--shadow-sm);
        }

        .navbar-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: -0.02em;
        }
        
        .brand span { color: var(--accent); }

        /* Container */
        .container {
            max-width: 1000px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            width: 100%;
            flex: 1;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.2rem;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: var(--radius-sm);
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1px solid transparent;
            font-family: 'Karla', sans-serif;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 2px 0 rgba(0,0,0,0.05);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: white;
            border-color: var(--border-color);
            color: var(--text-main);
        }

        .btn-secondary:hover {
            background-color: #fafaf9;
            border-color: #d6d3d1;
            color: #000;
        }

        .btn-danger { background-color: var(--danger); color: white; }
        
        .btn-danger-outline {
            background: transparent;
            color: var(--danger);
            border: 1px solid var(--danger);
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }
        
        .btn-danger-outline:hover {
            background-color: #fff1f2;
        }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card-header {
            padding: 1.5rem 2rem;
            background-color: #fafaf9; /* Slight contrast header */
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h2 {
            font-size: 1.4rem;
            margin: 0;
            color: var(--primary);
        }

        .card-body { padding: 2rem; }

        /* Forms */
        .form-group { margin-bottom: 1.5rem; }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-main);
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-color);
            background-color: #ffffff;
            font-family: 'Karla', sans-serif;
            font-size: 1rem;
            transition: border-color 0.15s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
        }

        /* Tables - Classic Striped */
        .table-responsive { overflow-x: auto; border: 1px solid var(--border-color); border-radius: var(--radius-sm); }
        
        .table { width: 100%; border-collapse: collapse; }

        .table th {
            padding: 1rem;
            text-align: left;
            font-family: 'Karla', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background-color: #f5f5f4;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border-color);
        }

        .table td { padding: 1rem; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        .table tr:last-child td { border-bottom: none; }
        .table tr:nth-child(even) { background-color: #fafaf9; } /* Zebra striping */

        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: var(--radius-sm);
            margin-bottom: 2rem;
            border-left: 4px solid var(--success);
            background-color: #ecfdf5;
            color: #064e3b;
            font-weight: 500;
        }
        
        /* Utils */
        .flex { display: flex; }
        .gap-2 { gap: 0.5rem; } .gap-4 { gap: 1rem; }
        .mb-4 { margin-bottom: 1rem; } .w-full { width: 100%; }
        
        .badge {
            padding: 0.35em 0.65em;
            font-size: 0.85em;
            font-weight: 600;
            border-radius: 4px;
        }
        .badge-low { background-color: #fff7ed; color: #9a3412; border: 1px solid #ffedd5; }
        .badge-good { background-color: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }
        
        /* Search Input Icon */
        .search-input {
             padding-left: 2.5rem;
             background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2378716c'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z' /%3E%3C/svg%3E");
             background-repeat: no-repeat;
             background-position: 0.75rem center;
             background-size: 1.1rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('products.index') }}" class="brand">Toko<span>Kampus</span></a>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <a href="{{ route('products.index') }}" class="btn btn-secondary" style="border:none; background:transparent;">Produk</a>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary" style="border:none; background:transparent;">Kategori</a>
                
                @if(session()->has('username'))
                    <span style="font-size: 0.9em; color: var(--text-muted);">
                        Halo, <b>{{ session('username') }}</b> ({{ session('role') }})
                    </span>
                    @if(session('role') === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger-outline">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                @endif
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>
