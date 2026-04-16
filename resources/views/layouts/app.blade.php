<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aspirasi App')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --primary-dark: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #1f2937;
            --light: #f8fafc;
            --shadow: 0 10px 25px rgba(0,0,0,0.1);
            --shadow-hover: 0 20px 40px rgba(0,0,0,0.15);
        }
        * { box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            line-height: 1.6; 
            color: var(--dark); 
            margin: 0; 
            background: linear-gradient(to bottom, #f0f9ff, var(--light)); 
            min-height: 100vh; 
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        header { 
            background: var(--primary); 
            color: white; 
            padding: 1.5rem 0; 
            text-align: center; 
            box-shadow: var(--shadow); 
            position: relative; 
            overflow: hidden;
        }
        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            animation: float 20s ease-in-out infinite;
        }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        header h1 { 
            margin: 0; 
            font-size: clamp(1.8rem, 5vw, 2.5rem); 
            font-weight: 800; 
            letter-spacing: -0.02em;
            position: relative; z-index: 1;
        }
        nav { 
            background: rgba(31,41,55,0.95); 
            backdrop-filter: blur(10px); 
            padding: 0.75rem 0; 
            box-shadow: var(--shadow); 
        }
        nav ul { 
            list-style: none; 
            margin: 0; 
            padding: 0; 
            display: flex; 
            justify-content: flex-end; 
            gap: 1.5rem; 
            flex-wrap: wrap; 
        }
        nav a, nav button { 
            color: rgba(255,255,255,0.9); 
            text-decoration: none; 
            padding: 0.75rem 1.5rem; 
            border-radius: 12px; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            font-weight: 500; 
            border: 1px solid transparent;
            background: transparent;
            cursor: pointer;
        }
        nav a:hover, nav button:hover { 
            background: rgba(255,255,255,0.15); 
            transform: translateY(-2px); 
            box-shadow: var(--shadow-hover); 
            color: white;
        }
        main { padding: 3rem 0; }
        .card { 
            background: rgba(255,255,255,0.95); 
            backdrop-filter: blur(20px); 
            border-radius: 20px; 
            box-shadow: var(--shadow); 
            overflow: hidden; 
            margin-bottom: 2rem; 
            transition: all 0.3s ease; 
            border: 1px solid rgba(255,255,255,0.2);
        }
        .card:hover { transform: translateY(-5px); box-shadow: var(--shadow-hover); }
        .card-header { 
            background: linear-gradient(135deg, rgba(255,255,255,0.8), rgba(255,255,255,0.4)); 
            padding: 1.5rem 2rem; 
            font-weight: 700; 
            font-size: 1.25rem;
            position: relative;
        }
        .card-body { padding: 2rem; }
        table { 
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0 0.75rem; 
            margin: 1rem 0; 
        }
        th { 
            background: rgba(255,255,255,0.6); 
            padding: 1rem 1.5rem; 
            text-align: left; 
            font-weight: 600; 
            text-transform: uppercase; 
            font-size: 0.875rem; 
            letter-spacing: 0.05em; 
            color: var(--dark);
        }
        td { 
            padding: 1.25rem 1.5rem; 
            background: rgba(255,255,255,0.7); 
        }
        tr:hover td { background: rgba(37,99,235,0.1); }
        .btn { 
            display: inline-flex; 
            align-items: center; 
            gap: 0.5rem; 
            padding: 0.75rem 1.5rem; 
            border: none; 
            border-radius: 12px; 
            cursor: pointer; 
            text-decoration: none; 
            font-weight: 600; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            font-size: 0.95rem;
        }
        .btn-primary { background: var(--primary); color: white; box-shadow: var(--shadow); }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: var(--shadow-hover); }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #dc2626; transform: translateY(-2px); }
        .btn-secondary { background: rgba(107,114,128,0.2); color: var(--dark); border: 1px solid rgba(107,114,128,0.3); }
        .btn-outline { background: transparent; color: var(--primary); border: 2px solid var(--primary); }
        .badge { 
            padding: 0.5rem 1rem; 
            border-radius: 50px; 
            font-size: 0.8rem; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 0.05em;
        }
        .badge-info { background: rgba(59,130,246,0.2); color: #3b82f6; }
        .badge-warning { background: rgba(245,158,11,0.2); color: #f59e0b; }
        .badge-success { background: rgba(16,185,129,0.2); color: #10b981; }
        .alert { 
            padding: 1.25rem 1.5rem; 
            margin-bottom: 2rem; 
            border-radius: 16px; 
            border-left: 5px solid; 
            box-shadow: var(--shadow); 
        }
        .alert-success { background: rgba(16,185,129,0.15); color: #047857; border-color: var(--success); }
        form { display: grid; gap: 1.5rem; }
        label { 
            font-weight: 600; 
            margin-bottom: 0.5rem; 
            color: var(--dark); 
            display: block;
        }
        input, select, textarea { 
            padding: 1rem 1.25rem; 
            border: 2px solid rgba(0,0,0,0.1); 
            border-radius: 12px; 
            font-size: 1rem; 
            transition: all 0.3s ease; 
            background: rgba(255,255,255,0.8);
        }
        input:focus, select:focus, textarea:focus { 
            outline: none; 
            border-color: var(--primary); 
            box-shadow: 0 0 0 4px rgba(102,126,234,0.15); 
            background: white;
        }
        .form-control.is-invalid {
            border-color: var(--danger);
        }
        .invalid-feedback { 
            color: var(--danger); 
            font-size: 0.875rem; 
            display: block; 
            margin-top: 0.25rem;
        }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; }
        .flex { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }
        @media (max-width: 768px) { 
            .container { padding: 0 1rem; } 
            nav ul { gap: 0.5rem; } 
            header h1 { font-size: 1.75rem; } 
            .card-body { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <header role="banner">
        <div class="container">
            <h1>
                <i class="fa fa-bullhorn" style="margin-right: 1rem; font-size: 2rem;"></i>
                Aspirasi App
            </h1>
        </div>
    </header>

    <nav role="navigation" aria-label="Main navigation">
        <div class="container">
            <ul>
                @auth
                    <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-gauge-high"></i> Dashboard</a></li>
                    @if(auth()->user()->role === 'siswa')
                        <li><a href="{{ route('siswa.dashboard') }}"><i class="fa fa-list"></i> Aspirasi Saya</a></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display: contents;">
                            @csrf
                            <button type="submit" aria-label="Logout" onclick="return confirm('Yakin logout?')">
                                <i class="fa fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}"><i class="fa fa-sign-in-alt"></i> Login</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <main role="main">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="fa fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="fa fa-exclamation-triangle"></i> {{ $errors->first() }}
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <footer role="contentinfo" style="background: var(--dark); color: white; padding: 2rem 0; margin-top: 4rem;">
        <div class="container">
            <p style="margin: 0; opacity: 0.8;">© 2024 Aspirasi App. Dibuat dengan ❤️ untuk sistem aspirasi sekolah.</p>
        </div>
    </footer>
</body>
</html>

