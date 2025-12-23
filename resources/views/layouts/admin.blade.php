<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - UD AGUNG MAKMUR')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --dark-slate: #1a1a2e;
            --navy-steel: #16213e;
            --charcoal: #0f0f23;
            --amber: #f59e0b;
            --burnt-orange: #d97706;
            --steel-gray: #64748b;
            --silver: #94a3b8;
            --white: #f8fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--dark-slate) 0%, var(--navy-steel) 50%, var(--charcoal) 100%);
            min-height: 100vh;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar-link {
            transition: all 0.3s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(217, 119, 6, 0.2) 100%);
            border-left: 3px solid var(--amber);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.3) 0%, rgba(217, 119, 6, 0.3) 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--amber) 0%, var(--burnt-orange) 100%);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark-slate);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--amber);
            border-radius: 3px;
        }
    </style>
    @stack('styles')
</head>

<body class="antialiased">
    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 z-40 w-72 h-screen transition-transform -translate-x-full md:translate-x-0 bg-gradient-to-b from-slate-900 to-slate-950 border-r border-white/10">
        <div class="h-full flex flex-col">
            <!-- Logo Section -->
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="bi bi-wrench-adjustable text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-white font-['Poppins']">ADMIN PANEL</h1>
                        <p class="text-xs text-gray-500">UD Agung Makmur</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 overflow-y-auto">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4 px-3">Menu Utama</p>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                            class="sidebar-link flex items-center p-3 text-gray-300 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <div class="w-10 h-10 bg-amber-500/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="bi bi-speedometer2 text-amber-400 text-lg"></i>
                            </div>
                            <span class="font-medium">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.kelola-antrian') }}"
                            class="sidebar-link flex items-center p-3 text-gray-300 rounded-xl {{ request()->routeIs('admin.kelola-antrian') ? 'active' : '' }}">
                            <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="bi bi-list-ol text-blue-400 text-lg"></i>
                            </div>
                            <span class="font-medium">Kelola Antrian</span>
                        </a>
                    </li>
                </ul>

                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4 mt-6 px-3">Master Data</p>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.services.index') }}"
                            class="sidebar-link flex items-center p-3 text-gray-300 rounded-xl {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                            <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="bi bi-tools text-green-400 text-lg"></i>
                            </div>
                            <span class="font-medium">Layanan Service</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.mekanik.index') }}"
                            class="sidebar-link flex items-center p-3 text-gray-300 rounded-xl {{ request()->routeIs('admin.mekanik.*') ? 'active' : '' }}">
                            <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center mr-3">
                                <i class="bi bi-person-gear text-purple-400 text-lg"></i>
                            </div>
                            <span class="font-medium">Kelola Mekanik</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Logout Section -->
            <div class="p-4 border-t border-white/10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center w-full p-3 text-gray-400 rounded-xl hover:bg-red-500/20 hover:text-red-400 transition group">
                        <div
                            class="w-10 h-10 bg-red-500/10 rounded-lg flex items-center justify-center mr-3 group-hover:bg-red-500/20">
                            <i class="bi bi-box-arrow-right text-lg"></i>
                        </div>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <div class="md:ml-72">
        <!-- Top bar -->
        <nav class="sticky top-0 z-30 glass-card border-b border-white/10 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button id="toggleSidebar" class="md:hidden text-white p-2 hover:bg-white/10 rounded-lg transition">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                    <div>
                        <h2 class="text-lg font-semibold text-white font-['Poppins']">@yield('page-title', 'Dashboard')
                        </h2>
                        <p class="text-xs text-gray-500">Selamat datang kembali, Admin!</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex items-center gap-3 glass-card px-4 py-2 rounded-xl">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-full flex items-center justify-center">
                            <i class="bi bi-person-fill text-white"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">{{ Session::get('user_name') }}</p>
                            <p class="text-xs text-gray-500">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <main class="p-6">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-xl flex items-center gap-3">
                    <i class="bi bi-check-circle-fill text-green-400 text-xl"></i>
                    <span class="text-green-400">{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-xl">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li class="text-red-400 flex items-center gap-2">
                                <i class="bi bi-exclamation-circle"></i>{{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <script>
        document.getElementById('toggleSidebar')?.addEventListener('click', function () {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        });
    </script>
    @stack('scripts')
</body>

</html>