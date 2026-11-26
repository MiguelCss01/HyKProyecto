@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $hora = (int) now()->format('H');
    $saludo = $hora < 12 ? '¡Buenos días' : ($hora < 19 ? '¡Buenas tardes' : '¡Buenas noches');
    $nombreAdmin = explode(' ', trim(auth()->user()->name ?? 'Administrador'))[0];
    $fechaHoy = \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY');
@endphp

<!-- Header sticky -->
<header class="bg-surface-container-lowest/95 backdrop-blur-md border-b border-outline-variant/60 px-6 lg:px-10 py-4 sticky top-0 z-40 flex items-center justify-between shadow-xs transition-all">
    <div class="flex items-center gap-3">
        <div class="relative flex h-3 w-3 items-center justify-center">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
        </div>
        <div>
            <h2 class="font-headline-md text-xl lg:text-2xl font-bold text-on-surface tracking-tight">Panel de Control</h2>
            <p class="text-xs text-on-surface-variant hidden sm:block">Vista general de rendimiento y operaciones de HyK Mayorista</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <div class="hidden md:flex items-center gap-2 text-xs text-on-surface-variant bg-surface-container-low px-3.5 py-1.5 rounded-full border border-outline-variant/50 shadow-2xs">
            <span class="material-symbols-outlined text-[16px] text-primary">calendar_today</span>
            <span class="capitalize">{{ $fechaHoy }}</span>
        </div>
        <a href="{{ route('catalogo') }}" target="_blank" class="inline-flex items-center gap-2 bg-surface hover:bg-surface-container-low border border-outline-variant text-on-surface font-label-md py-2 px-4 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 hover:shadow-sm hover:-translate-y-0.5 active:translate-y-0 group">
            <span class="material-symbols-outlined text-[18px] text-primary transition-transform group-hover:scale-110">storefront</span>
            <span>Ver Catálogo</span>
            <span class="material-symbols-outlined text-[14px] text-on-surface-variant transition-transform group-hover:translate-x-0.5">arrow_outward</span>
        </a>
    </div>
</header>

<div class="flex-1 overflow-auto p-6 lg:p-10 custom-scrollbar">
    <div class="max-w-[1440px] mx-auto space-y-7">

        <!-- HERO / SALUDO ANIMADO AL ADMIN -->
        <div class="anim-fade-up anim-delay-1 relative overflow-hidden rounded-2xl bg-gradient-to-r from-stone-900 via-neutral-900 to-stone-950 text-white p-6 sm:p-8 lg:p-9 shadow-xl border border-neutral-800">
            <!-- Glows decorativos animados de fondo -->
            <div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-primary/25 blur-3xl pointer-events-none animate-glow-shift"></div>
            <div class="absolute right-1/3 -bottom-20 w-64 h-64 rounded-full bg-emerald-500/15 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-2xl space-y-2.5">
                    <!-- Badge superior -->
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/10 text-xs font-medium text-neutral-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Panel Administrador Activo</span>
                        <span class="text-white/40">•</span>
                        <span class="text-neutral-300">HyK Mayorista</span>
                    </div>

                    <!-- Saludo principal con emoji ondeante animado -->
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-headline-lg font-bold tracking-tight text-white flex items-center flex-wrap gap-2 sm:gap-3">
                        <span>{{ $saludo }}, {{ $nombreAdmin }}!</span>
                        <span class="animate-wave text-3xl sm:text-4xl inline-block select-none" role="img" aria-label="Saludo">👋</span>
                    </h1>

                    <p class="text-sm sm:text-base text-neutral-300 font-body-md leading-relaxed">
                        ¡Bienvenido de vuelta a tu centro de control! Aquí tienes el pulso de pedidos, stock y actividad de hoy.
                    </p>
                </div>

                <!-- Chips resumen rápido en el banner -->
                <div class="flex sm:flex-row md:flex-col gap-3 shrink-0">
                    <div class="flex items-center gap-3 bg-white/5 backdrop-blur-md border border-white/10 rounded-xl px-4 py-2.5 hover:bg-white/10 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-primary/20 border border-primary/30 flex items-center justify-center text-primary-fixed-dim">
                            <span class="material-symbols-outlined text-[20px]">local_shipping</span>
                        </div>
                        <div>
                            <div class="text-[11px] uppercase tracking-wider text-neutral-400 font-semibold">Pendientes</div>
                            <div class="text-base font-bold text-white">{{ $pedidosPendientes }} pedidos</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 bg-white/5 backdrop-blur-md border border-white/10 rounded-xl px-4 py-2.5 hover:bg-white/10 transition-colors">
                        <div class="w-9 h-9 rounded-lg {{ $bajoStock > 0 ? 'bg-amber-500/20 border border-amber-500/30 text-amber-300' : 'bg-emerald-500/20 border border-emerald-500/30 text-emerald-300' }} flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">{{ $bajoStock > 0 ? 'warning' : 'check_circle' }}</span>
                        </div>
                        <div>
                            <div class="text-[11px] uppercase tracking-wider text-neutral-400 font-semibold">Alerta Stock</div>
                            <div class="text-base font-bold {{ $bajoStock > 0 ? 'text-amber-300' : 'text-emerald-300' }}">
                                {{ $bajoStock > 0 ? $bajoStock . ' por agotar' : 'Todo en orden' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metrics Section con animaciones de entrada y hover -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <!-- Low Stock Alert -->
            <div class="anim-fade-up anim-delay-2 admin-card-hover rounded-2xl border p-5 flex flex-col justify-between relative overflow-hidden transition-all duration-300 {{ $bajoStock > 0 ? 'bg-gradient-to-br from-red-50 to-red-100/50 border-red-200/80 shadow-xs' : 'bg-surface-container-lowest border-outline-variant/60 shadow-xs' }}">
                <div class="flex justify-between items-start mb-4">
                    <div class="space-y-1">
                        <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider {{ $bajoStock > 0 ? 'text-red-700' : 'text-on-surface-variant' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $bajoStock > 0 ? 'bg-red-500 animate-pulse' : 'bg-outline' }}"></span>
                            Productos con bajo stock
                        </div>
                        <p class="font-headline-lg text-3xl sm:text-4xl font-bold {{ $bajoStock > 0 ? 'text-red-600' : 'text-on-surface' }}">{{ $bajoStock }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl {{ $bajoStock > 0 ? 'bg-red-100 text-red-600 border border-red-200' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center shadow-xs">
                        <span class="material-symbols-outlined text-2xl">{{ $bajoStock > 0 ? 'warning' : 'inventory_2' }}</span>
                    </div>
                </div>
                <div class="pt-3 border-t {{ $bajoStock > 0 ? 'border-red-200/60' : 'border-outline-variant/40' }} mt-2">
                    <a href="{{ route('admin.productos.index') }}" class="text-xs font-semibold hover:underline inline-flex items-center gap-1.5 group {{ $bajoStock > 0 ? 'text-red-700' : 'text-primary' }}">
                        <span>Revisar inventario</span>
                        <span class="material-symbols-outlined text-sm transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="anim-fade-up anim-delay-3 admin-card-hover rounded-2xl border border-outline-variant/60 bg-surface-container-lowest p-5 shadow-xs flex flex-col justify-between relative overflow-hidden transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="space-y-1">
                        <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-on-surface-variant">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                            Pedidos pendientes
                        </div>
                        <p class="font-headline-lg text-3xl sm:text-4xl font-bold text-on-surface">{{ $pedidosPendientes }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-primary-light text-primary border border-primary-border/40 flex items-center justify-center shadow-xs">
                        <span class="material-symbols-outlined text-2xl">local_shipping</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-outline-variant/40 mt-2">
                    <a href="{{ route('admin.pedidos.index') }}" class="text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1.5 group">
                        <span>Ver todos los pedidos</span>
                        <span class="material-symbols-outlined text-sm transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Today's Revenue -->
            <div class="anim-fade-up anim-delay-4 admin-card-hover rounded-2xl border border-outline-variant/60 bg-surface-container-lowest p-5 shadow-xs flex flex-col justify-between relative overflow-hidden transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="space-y-1">
                        <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-on-surface-variant">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Ingresos de Hoy
                        </div>
                        <p class="font-headline-lg text-2xl sm:text-3xl font-bold text-on-surface">${{ number_format($ingresosHoy, 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shadow-xs">
                        <span class="material-symbols-outlined text-2xl">payments</span>
                    </div>
                </div>
                <div class="space-y-2 pt-2 border-t border-outline-variant/40 mt-2">
                    <div class="flex justify-between text-[11px] text-on-surface-variant font-medium">
                        <span>Ventas registradas</span>
                        <span class="text-emerald-700 font-bold">Activo</span>
                    </div>
                    <div class="w-full bg-surface-container-high rounded-full h-2 overflow-hidden">
                        <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full transition-all duration-1000" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Summary Tables -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 anim-fade-up anim-delay-5">
            <!-- Últimos Pedidos -->
            <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-2xl shadow-xs overflow-hidden flex flex-col transition-all duration-200 hover:shadow-sm">
                <div class="p-4 sm:p-5 border-b border-outline-variant/50 bg-surface-container-low/60 flex justify-between items-center">
                    <h3 class="font-bold text-on-surface flex items-center gap-2.5 text-sm sm:text-base">
                        <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                        </span>
                        Últimos Pedidos
                    </h3>
                    <a href="{{ route('admin.pedidos.index') }}" class="text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1 group">
                        <span>Ver más</span>
                        <span class="material-symbols-outlined text-[14px] transition-transform group-hover:translate-x-0.5">chevron_right</span>
                    </a>
                </div>
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider bg-surface-container-low/40 border-b border-outline-variant/30">
                                <th class="py-2.5 px-4">Pedido</th>
                                <th class="py-2.5 px-4">Cliente</th>
                                <th class="py-2.5 px-4">Estado</th>
                                <th class="py-2.5 px-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/40">
                            @forelse($ultimosPedidos as $pedido)
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-on-surface">#{{ str_pad($pedido->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-[11px] text-on-surface-variant flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[12px]">schedule</span>
                                            {{ $pedido->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-on-surface font-medium">
                                        {{ $pedido->user->name ?? 'Cliente Eliminado' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex items-center gap-1 bg-primary-fixed text-on-primary-fixed px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider">
                                            <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                            {{ $pedido->estado }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right font-bold text-primary">
                                        ${{ number_format($pedido->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-on-surface-variant text-sm">
                                        <span class="material-symbols-outlined text-3xl text-outline-variant block mb-1">inbox</span>
                                        No hay pedidos recientes.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Nuevos Clientes -->
            <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-2xl shadow-xs overflow-hidden flex flex-col transition-all duration-200 hover:shadow-sm">
                <div class="p-4 sm:p-5 border-b border-outline-variant/50 bg-surface-container-low/60 flex justify-between items-center">
                    <h3 class="font-bold text-on-surface flex items-center gap-2.5 text-sm sm:text-base">
                        <span class="w-8 h-8 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">group_add</span>
                        </span>
                        Nuevos Clientes
                    </h3>
                    <a href="{{ route('admin.usuarios.index') }}" class="text-xs font-semibold text-primary hover:underline inline-flex items-center gap-1 group">
                        <span>Ver todos</span>
                        <span class="material-symbols-outlined text-[14px] transition-transform group-hover:translate-x-0.5">chevron_right</span>
                    </a>
                </div>
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider bg-surface-container-low/40 border-b border-outline-variant/30">
                                <th class="py-2.5 px-4">Cliente</th>
                                <th class="py-2.5 px-4">Tipo</th>
                                <th class="py-2.5 px-4 text-right">Registro</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/40">
                            @forelse($nuevosClientes as $cliente)
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="py-3 px-4 flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-primary/10 text-primary border border-primary/20 flex items-center justify-center font-bold text-xs uppercase shrink-0 shadow-xs">
                                            {{ substr($cliente->name, 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-bold text-on-surface truncate">{{ $cliente->name }}</div>
                                            <div class="text-[11px] text-on-surface-variant truncate">{{ $cliente->email }}</div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex bg-surface-container-high text-on-surface px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wider">
                                            {{ $cliente->tipo_cliente }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right text-xs text-on-surface-variant">
                                        {{ $cliente->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-8 text-center text-on-surface-variant text-sm">
                                        <span class="material-symbols-outlined text-3xl text-outline-variant block mb-1">person_off</span>
                                        No hay clientes nuevos.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
