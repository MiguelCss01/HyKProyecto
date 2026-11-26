<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - HyK Mayorista</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined.fill {
            font-variation-settings: 'FILL' 1;
        }
        /* Custom scrollbar for data table */
        .custom-scrollbar::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c1c1c1; 
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8; 
        }

        /* Animaciones para el Panel de Administrador */
        @keyframes waveHand {
            0% { transform: rotate(0deg); }
            10% { transform: rotate(16deg); }
            20% { transform: rotate(-8deg); }
            30% { transform: rotate(16deg); }
            40% { transform: rotate(-4deg); }
            50% { transform: rotate(12deg); }
            60% { transform: rotate(0deg); }
            100% { transform: rotate(0deg); }
        }
        .animate-wave {
            display: inline-block;
            transform-origin: 70% 70%;
            animation: waveHand 2.2s infinite ease-in-out;
        }

        @keyframes adminFadeInUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .anim-fade-up {
            animation: adminFadeInUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .anim-delay-1 { animation-delay: 0.05s; }
        .anim-delay-2 { animation-delay: 0.12s; }
        .anim-delay-3 { animation-delay: 0.19s; }
        .anim-delay-4 { animation-delay: 0.26s; }
        .anim-delay-5 { animation-delay: 0.33s; }

        @keyframes glowShift {
            0%, 100% { opacity: 0.35; transform: scale(1); }
            50% { opacity: 0.65; transform: scale(1.08); }
        }
        .animate-glow-shift {
            animation: glowShift 6s ease-in-out infinite;
        }

        .admin-card-hover {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .admin-card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.06), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
        }

        /* Reglas para evitar colapso flex/grid de modales en el panel admin */
        #modal-logout,
        #modal-delete-client {
            position: fixed !important;
            inset: 0 !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            max-width: 100vw !important;
            z-index: 99999 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
            flex-grow: 0 !important;
        }
        #modal-logout.pointer-events-none,
        #modal-delete-client.pointer-events-none {
            pointer-events: none !important;
        }
        #modal-logout.pointer-events-auto,
        #modal-delete-client.pointer-events-auto {
            pointer-events: auto !important;
        }
        #modal-logout-card,
        #modal-delete-client-card {
            width: 100% !important;
            max-width: 28rem !important;
            min-width: 280px !important;
            margin: auto !important;
            flex-shrink: 0 !important;
            box-sizing: border-box !important;
        }
    </style>
</head>
<body class="bg-background text-on-surface h-full flex antialiased">
    <!-- SideNavBar -->
    <aside class="h-full w-64 fixed left-0 top-0 bg-surface border-r border-outline-variant flex flex-col py-lg z-50">
        <!-- Brand Logo -->
        <div class="px-lg mb-xl flex items-center gap-md group cursor-default">
            <div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center shrink-0 shadow-sm border border-outline-variant/30 transition-transform duration-300 group-hover:scale-105">
                <span class="material-symbols-outlined text-on-primary-container fill" data-icon="storefront">storefront</span>
            </div>
            <div>
                <h1 class="font-headline-md text-headline-md font-bold text-primary truncate leading-tight">HyK Mayorista</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-none">Portal de Administración</p>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <nav class="flex-1 flex flex-col gap-sm">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-md font-label-md py-3 px-lg transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'text-primary border-r-4 border-primary bg-primary-fixed-dim/15 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high hover:translate-x-0.5' }}">
                <span class="material-symbols-outlined transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('admin.dashboard') ? 'fill text-primary' : 'group-hover:text-primary' }}" data-icon="dashboard">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.productos.index') }}" class="flex items-center gap-md font-label-md py-3 px-lg transition-all duration-200 group {{ request()->routeIs('admin.productos.*') ? 'text-primary border-r-4 border-primary bg-primary-fixed-dim/15 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high hover:translate-x-0.5' }}">
                <span class="material-symbols-outlined transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('admin.productos.*') ? 'fill text-primary' : 'group-hover:text-primary' }}" data-icon="inventory">inventory</span>
                <span>Catálogo y Stock</span>
            </a>
            <a href="{{ route('admin.pedidos.index') }}" class="flex items-center gap-md font-label-md py-3 px-lg transition-all duration-200 group {{ request()->routeIs('admin.pedidos.*') ? 'text-primary border-r-4 border-primary bg-primary-fixed-dim/15 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high hover:translate-x-0.5' }}">
                <span class="material-symbols-outlined transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('admin.pedidos.*') ? 'fill text-primary' : 'group-hover:text-primary' }}" data-icon="receipt_long">receipt_long</span>
                <span>Pedidos Entrantes</span>
            </a>
            <a href="{{ route('admin.usuarios.index') }}" class="flex items-center gap-md font-label-md py-3 px-lg transition-all duration-200 group {{ request()->routeIs('admin.usuarios.*') ? 'text-primary border-r-4 border-primary bg-primary-fixed-dim/15 font-semibold' : 'text-on-surface-variant hover:bg-surface-container-high hover:translate-x-0.5' }}">
                <span class="material-symbols-outlined transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('admin.usuarios.*') ? 'fill text-primary' : 'group-hover:text-primary' }}" data-icon="group">group</span>
                <span>Clientes</span>
            </a>
        </nav>

        <!-- User Profile (Bottom of nav) -->
        <div class="mt-auto px-lg pt-lg border-t border-outline-variant/50">
            <div class="flex items-center gap-md p-2 -mx-2 rounded-lg transition-colors">
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white font-bold text-xs uppercase">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-label-md text-label-md text-on-surface truncate">{{ auth()->user()->name ?? 'Admin User' }}</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant truncate text-[12px]">{{ auth()->user()->email ?? 'admin@hyk.com' }}</p>
                </div>
                
                <button type="button" onclick="openLogoutModal()" title="Cerrar sesión" class="ml-auto text-on-surface-variant hover:text-error transition-colors flex cursor-pointer">
                    <span class="material-symbols-outlined text-sm">logout</span>
                </button>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="ml-64 flex-1 h-full flex flex-col overflow-hidden bg-background relative">
        @if (session('success'))
            <div class="alert-auto-dismiss m-4 bg-[#d4edda] border border-[#c3e6cb] text-[#155724] px-4 py-3 rounded z-50 absolute top-0 right-0 shadow-lg transition-opacity duration-500">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert-auto-dismiss m-4 bg-[#f8d7da] border border-[#f5c6cb] text-[#721c24] px-4 py-3 rounded z-50 absolute top-0 right-0 shadow-lg transition-opacity duration-500">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        // Ocultar alertas automáticamente después de 3 segundos
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-auto-dismiss');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 3000);
    </script>
    <x-modal-logout />
</body>
</html>
