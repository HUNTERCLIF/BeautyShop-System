<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Glam | Luxury Beauty Experience</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --baby-pink: #f8d7da;
            --soft-pink: #f9e7e8;
            --pink-accent: #e8b4b8;
            --gold: #d4af37;
            --light-gold: #f5e8c8;
            --dark-gold: #b8941f;
            --sidebar-width: 280px;
        }
        
        body {
            background-color: #fefefe;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--baby-pink), var(--pink-accent));
            color: #333;
            transition: all 0.3s;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            background: rgba(255, 255, 255, 0.3);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header h3 {
            color: var(--gold);
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .sidebar-header p {
            color: rgba(0, 0, 0, 0.7);
            font-size: 0.9rem;
            margin: 5px 0 0 0;
        }
        
        .sidebar-content {
            padding: 20px 0;
            flex-grow: 1;
            overflow-y: auto;
        }
        
        .nav-link {
            color: rgba(0, 0, 0, 0.85);
            padding: 12px 20px;
            margin: 2px 15px;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        
        .nav-link:hover, .nav-link.active {
            color: #000;
            background-color: rgba(255, 255, 255, 0.5);
            transform: translateX(5px);
        }
        
        .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 12px;
            font-size: 1.1rem;
            color: var(--gold);
        }
        
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.3);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), var(--dark-gold));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 12px;
        }
        
        .user-details {
            flex-grow: 1;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .user-role {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        /* Main Content */
        #content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: linear-gradient(135deg, var(--soft-pink) 0%, white 50%, var(--soft-pink) 100%);
        }
        
        .top-navbar {
            background: white;
            border-radius: 10px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid var(--gold);
        }
        
        .page-title h1 {
            color: #333;
            font-weight: 700;
            margin: 0;
            font-size: 1.8rem;
        }
        
        .page-title p {
            color: #6c757d;
            margin: 5px 0 0 0;
        }
        
        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            font-weight: 500;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }
        
        .alert-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--baby-pink), var(--pink-accent));
            color: #333;
            border: none;
            font-weight: 600;
            padding: 15px 20px;
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--gold), var(--dark-gold));
            border: none;
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--dark-gold), var(--gold));
            color: white;
        }
        
        .btn-outline-primary {
            border-color: var(--gold);
            color: var(--gold);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--gold);
            border-color: var(--gold);
            color: white;
        }
        
        /* Badges */
        .bg-warning {
            background-color: var(--gold) !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            #sidebar {
                width: 100%;
                height: auto;
            }
            
            .sidebar-content {
                display: flex;
                overflow-x: auto;
                padding: 15px 0;
            }
            
            .nav-link {
                white-space: nowrap;
                flex-shrink: 0;
            }
            
            .sidebar-footer {
                display: none;
            }
            
            #content {
                padding: 15px;
            }
        }
        
        /* Toggle Button for Mobile */
        #sidebarToggle {
            display: none;
            background: var(--gold);
            border: none;
            border-radius: 5px;
            color: white;
            padding: 8px 12px;
            margin-right: 15px;
        }
        
        @media (max-width: 768px) {
            #sidebarToggle {
                display: block;
            }
            
            #sidebar {
                position: fixed;
                height: 100vh;
                transform: translateX(-100%);
            }
            
            #sidebar.active {
                transform: translateX(0);
            }
        }
        
        /* Golden logo styling */
        .gold-logo {
            color: var(--gold);
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        
        /* Golden accents */
        .gold-accent {
            color: var(--gold);
        }
        
        /* Golden border */
        .gold-border {
            border-color: var(--gold) !important;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-crown me-2 gold-logo"></i>The Royal Glam</h3>
            <p>Luxury Beauty Experience</p>
        </div>
        
        <div class="sidebar-content">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('appointments.index') }}">
                        <i class="fas fa-calendar-plus"></i>New Appointment
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('payments.process') }}">
                        <i class="fas fa-credit-card"></i>Process Payment
                    </a>
                </li>
                
                @auth
                    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('employees.manage'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('employees.index') }}">
                            <i class="fas fa-users"></i>Beauty Experts
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('services.manage'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('services.index') }}">
                            <i class="fas fa-spa"></i>Services
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('products.manage'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">
                            <i class="fas fa-palette"></i>Products
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('clients.manage'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('clients.index') }}">
                            <i class="fas fa-user-friends"></i>Clients
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->canAccess('reports.view'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reports.sales') }}">
                            <i class="fas fa-chart-bar"></i>Reports
                        </a>
                    </li>
                    @endif
                @endauth
            </ul>
        </div>
        
        <div class="sidebar-footer">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="fas fa-sign-in-alt me-1"></i>Login
                </a>
            @else
                <div class="user-info">
                    <div class="user-avatar">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">
                            <span class="badge bg-{{ Auth::user()->isAdmin() ? 'warning' : 'info' }}">
                                {{ ucfirst(Auth::user()->role) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    <a class="btn btn-outline-primary btn-sm me-2 flex-fill" href="#">
                        <i class="fas fa-user"></i> Profile
                    </a>
                    <a class="btn btn-outline-primary btn-sm flex-fill" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            @endguest
        </div>
    </nav>

    <!-- Main Content -->
    <div id="content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <button type="button" id="sidebarToggle" class="btn d-md-none">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="page-title">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <p>@yield('page-subtitle', 'Welcome to The Royal Glam Management System')</p>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="input-group me-3 d-none d-md-flex" style="max-width: 300px;">
                    <input type="text" class="form-control" placeholder="Search...">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cog gold-accent"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        <!-- Page Content -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                });
            }
            
            // Close sidebar when clicking on a link in mobile view
            if (window.innerWidth < 768) {
                const navLinks = document.querySelectorAll('.nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        sidebar.classList.remove('active');
                    });
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>