<aside class="sidebar">
    <div class="brand"><span class="brand-mark">N</span><span>Nexo<small>PERSONAS</small></span></div>
    <nav aria-label="Navegación principal">
        <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>◈</span> Vista general</a>
        <a class="nav-item {{ request()->routeIs('people.index', 'people.show') ? 'active' : '' }}" href="{{ route('people.index') }}"><span>○</span> Personas</a>
        <a class="nav-item {{ request()->routeIs('cost-centers.*') ? 'active' : '' }}" href="{{ route('cost-centers.index') }}"><span>▦</span> Centros de coste</a>
        <a class="nav-item {{ request()->routeIs('people.available') ? 'active' : '' }}" href="{{ route('people.available') }}"><span>✦</span> Disponibles <b class="nav-badge">{{ \App\Models\Employee::whereNull('cost_center_id')->count() }}</b></a>
        <a class="nav-item" href="#"><span>◌</span> Reportes</a>
    </nav>
    <div class="sidebar-help"><span>?</span><div><strong>¿Necesitas ayuda?</strong><small>Centro de soporte</small></div></div>
    <div class="profile"><div class="avatar">JP</div><div><strong>José Puebla</strong><small>Gerente general</small></div><button aria-label="Opciones">⋮</button></div>
</aside>
