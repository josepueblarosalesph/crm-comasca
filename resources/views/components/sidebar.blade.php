<input class="mobile-menu-toggle" type="checkbox" id="mobile-menu-toggle" aria-hidden="true">
<aside class="sidebar" id="mobile-sidebar" aria-label="Menú principal">
    <label class="sidebar-close" for="mobile-menu-toggle" aria-label="Cerrar menú">×</label>
    <div class="brand"><span class="brand-mark">N</span><span>Nexo<small>PERSONAS</small></span></div>
    <nav aria-label="Navegación principal">
        <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>◈</span> Vista general</a>
        <a class="nav-item {{ request()->routeIs('people.index', 'people.show') ? 'active' : '' }}" href="{{ route('people.index') }}"><span>○</span> Personas</a>
        <a class="nav-item {{ request()->routeIs('cost-centers.*') ? 'active' : '' }}" href="{{ route('cost-centers.index') }}"><span>▦</span> Centros de coste</a>
        <a class="nav-item {{ request()->routeIs('machinery.*') ? 'active' : '' }}" href="{{ route('machinery.index') }}"><span>▣</span> Maquinaria</a>
        <a class="nav-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}"><span>▰</span> Vehículos</a>
        <a class="nav-item {{ request()->routeIs('people.available') ? 'active' : '' }}" href="{{ route('people.available') }}"><span>✦</span> Disponibles <b class="nav-badge">{{ \App\Models\Employee::whereNull('cost_center_id')->count() }}</b></a>
        <a class="nav-item {{ request()->routeIs('projection.*') ? 'active' : '' }}" href="{{ route('projection.index') }}"><span>◴</span> Proyección</a>
        <a class="nav-item {{ request()->routeIs('assistant.*') ? 'active' : '' }}" href="{{ route('assistant.index') }}"><span>✧</span> Asistente</a>
    </nav>
    <div class="sidebar-help"><span>?</span><div><strong>¿Necesitas ayuda?</strong><small>Centro de soporte</small></div></div>
    <div class="profile"><div class="avatar">JP</div><div><strong>José Puebla</strong><small>Gerente general</small></div><button aria-label="Opciones">⋮</button></div>
</aside>
<label class="sidebar-backdrop" for="mobile-menu-toggle" aria-label="Cerrar menú"></label>
