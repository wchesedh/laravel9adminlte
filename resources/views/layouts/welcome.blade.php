<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masonic Lodge - Welcome</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --masonic-gold: #D4AF37;
            --masonic-blue: #1B365D;
            --masonic-dark: #0F1B2E;
        }
        
        body {
            background: linear-gradient(135deg, var(--masonic-dark) 0%, var(--masonic-blue) 100%);
            color: #fff;
            font-family: 'Georgia', serif;
        }
        
        .navbar {
            background: rgba(27, 54, 93, 0.95) !important;
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            color: var(--masonic-gold) !important;
            font-weight: bold;
        }
        
        .nav-link {
            color: #fff !important;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--masonic-gold) !important;
        }
        
        .hero-section {
            background: linear-gradient(rgba(15, 27, 46, 0.8), rgba(27, 54, 93, 0.8)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23D4AF37" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            padding: 100px 0;
            text-align: center;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            color: var(--masonic-gold);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: #fff;
            margin-bottom: 40px;
        }
        
        .masonic-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .masonic-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.2);
        }
        
        .card-title {
            color: var(--masonic-gold);
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .btn-masonic {
            background: linear-gradient(45deg, var(--masonic-gold), #F4D03F);
            border: none;
            color: var(--masonic-dark);
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .btn-masonic:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
            color: var(--masonic-dark);
        }
        
        .masonic-icon {
            font-size: 3rem;
            color: var(--masonic-gold);
            margin-bottom: 20px;
        }
        
        .footer {
            background: var(--masonic-dark);
            padding: 40px 0;
            margin-top: 80px;
        }
        
        .quote-section {
            background: rgba(212, 175, 55, 0.1);
            border-left: 4px solid var(--masonic-gold);
            padding: 20px;
            margin: 20px 0;
            font-style: italic;
        }
        
        /* Admin-specific styles */
        .activity-list {
            max-height: 200px;
            overflow-y: auto;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-item i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .activity-item span {
            flex: 1;
            margin-right: 10px;
        }
        
        .activity-item small {
            color: rgba(255, 255, 255, 0.6);
        }
        
        /* Enhanced card animations */
        .masonic-card {
            position: relative;
            overflow: hidden;
        }
        
        .masonic-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .masonic-card:hover::before {
            left: 100%;
        }
        
        /* Stats cards special styling */
        .masonic-card h3.card-title {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        /* Responsive improvements */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .masonic-card h3.card-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-compass"></i> Masonic Lodge
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if(Auth::check())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile') }}">
                                <i class="fas fa-user"></i> Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                {{ csrf_field() }}
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 80px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 style="color: var(--masonic-gold);">Masonic Lodge</h5>
                    <p>Dedicated to brotherhood, charity, and truth.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; {{ date('Y') }} Masonic Lodge. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 