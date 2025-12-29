<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .sidebar-gradient {
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
        }

        .menu-item {
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(180deg, #60a5fa, #3b82f6);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .menu-item.active::before,
        .menu-item:hover::before {
            transform: scaleY(1);
        }

        .menu-item.active {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0.05) 100%);
        }

        .menu-item:hover:not(.active) {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
            transform: translateX(4px);
        }

        .menu-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .icon-bounce {
            animation: bounce-subtle 2s infinite;
        }

        @keyframes bounce-subtle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }

        .fade-in {
            animation: fadeIn 0.2s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .pulse-glow {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .sidebar-overlay {
            transition: opacity 0.3s ease;
        }

        #sidebar {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .user-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .notification-badge {
            animation: pulse-badge 2s infinite;
        }

        @keyframes pulse-badge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .mobile-header {
            background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 100%);
        }

        .logout-button {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.3s ease;
        }

        .logout-button:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background-color: rgba(0, 0, 0, 0.6);
                z-index: 40;
                backdrop-filter: blur(4px);
            }
            .sidebar-overlay.hidden {
                opacity: 0;
                pointer-events: none;
            }
        }

        .menu-icon {
            transition: transform 0.3s ease;
        }

        .menu-item:hover .menu-icon {
            transform: scale(1.15) rotate(5deg);
        }

        .main-content {
            background: rgba(249, 250, 251, 0.8);
            backdrop-filter: blur(10px);
            min-height: calc(100vh - 3.5rem);
        }

        @media (min-width: 768px) {
            .main-content {
                min-height: 100vh;
            }
        }
    </style>
</head>
<body>

<!-- Mobile Menu Overlay -->
<div id="sidebarOverlay" class="sidebar-overlay hidden md:hidden" onclick="toggleSidebar()"></div>

<!-- Mobile Header -->
<header class="md:hidden mobile-header shadow-xl fixed top-0 left-0 right-0 z-30">
    <div class="flex items-center justify-between px-4 py-3">
        <button onclick="toggleSidebar()" class="text-white hover:bg-white/20 p-2 rounded-lg transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white/50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <h1 class="font-bold text-lg text-white flex items-center">
            <i class="fas fa-shield-halved mr-2"></i>
            Admin Panel
        </h1>
        <div class="w-10"></div>
    </div>
</header>

<div class="flex pt-14 md:pt-0">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-72 sidebar-gradient shadow-2xl fixed md:sticky top-0 left-0 bottom-0 md:h-screen z-40 transform -translate-x-full md:translate-x-0 overflow-y-auto flex flex-col">

        <!-- Logo Header -->
        <div class="p-6 border-b border-white/10 fade-in mt-14 md:mt-0 flex-shrink-0">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-white/10 backdrop-blur-xl flex items-center justify-center icon-bounce">
                    <i class="fas fa-crown text-3xl text-yellow-300"></i>
                </div>
                <h1 class="font-bold text-xl text-white">Admin Panel</h1>
                <p class="text-xs text-blue-200 mt-1">Management Dashboard</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="p-4 space-y-2 flex-1">
            <a href="{{ route('admin.dashboard') }}"
               class="menu-item flex items-center px-4 py-3.5 rounded-xl text-white group {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <div class="menu-icon w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center mr-3 group-hover:bg-white/20">
                    <i class="fas fa-chart-line text-lg"></i>
                </div>
                <div class="flex-1">
                    <span class="font-semibold">Dashboard</span>
                    <p class="text-xs text-blue-200 group-hover:text-white">Overview & Stats</p>
                </div>
                @if(request()->routeIs('admin.dashboard'))
                <i class="fas fa-chevron-right pulse-glow"></i>
                @endif
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="menu-item flex items-center px-4 py-3.5 rounded-xl text-white group {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <div class="menu-icon w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center mr-3 group-hover:bg-white/20">
                    <i class="fas fa-box text-lg"></i>
                </div>
                <div class="flex-1">
                    <span class="font-semibold">Produk</span>
                    <p class="text-xs text-blue-200 group-hover:text-white">Manage Products</p>
                </div>
                @if(request()->routeIs('admin.products.*'))
                <i class="fas fa-chevron-right pulse-glow"></i>
                @endif
            </a>

            <a href="{{ route('admin.payments.index') }}"
               class="menu-item flex items-center px-4 py-3.5 rounded-xl text-white group {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <div class="menu-icon w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center mr-3 group-hover:bg-white/20">
                    <i class="fas fa-credit-card text-lg"></i>
                </div>
                <div class="flex-1">
                    <span class="font-semibold">Pembayaran</span>
                    <p class="text-xs text-blue-200 group-hover:text-white">Payment Verification</p>
                </div>
                @if(request()->routeIs('admin.payments.*'))
                <i class="fas fa-chevron-right pulse-glow"></i>
                <span class="notification-badge w-2 h-2 bg-red-500 rounded-full"></span>
                @endif
            </a>

            <div class="pt-4 mt-4 border-t border-white/10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button w-full flex items-center px-4 py-3.5 rounded-xl text-white font-semibold shadow-lg">
                        <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center mr-3">
                            <i class="fas fa-sign-out-alt text-lg"></i>
                        </div>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>

        <!-- User Info -->
        <div class="p-4 border-t border-white/10 glass-effect flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="user-avatar w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </p>
                    <p class="text-xs text-gray-600 truncate">
                        {{ auth()->user()->email ?? 'admin@example.com' }}
                    </p>
                </div>
                <div class="w-2 h-2 bg-green-500 rounded-full pulse-glow"></div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 main-content">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @yield('content')
        </div>
    </main>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // Close sidebar when clicking on a link (mobile)
    document.querySelectorAll('#sidebar a').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 768) {
                toggleSidebar();
            }
        });
    });

    // Close sidebar on window resize if desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.add('hidden');
        }
    });

    // Add fade-in animation to menu items (only on first load)
    let hasAnimated = false;
    document.addEventListener('DOMContentLoaded', () => {
        if (!hasAnimated) {
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.05}s`;
                item.classList.add('fade-in');
            });
            hasAnimated = true;
        }
    });
</script>

</body>
</html>
