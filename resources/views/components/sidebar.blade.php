<input class="mobile-menu-toggle" type="checkbox" id="mobile-menu-toggle" aria-hidden="true">
<aside class="sidebar" id="mobile-sidebar" aria-label="Menú principal">
    <label class="sidebar-close" for="mobile-menu-toggle" aria-label="Cerrar menú">×</label>
    <div class="brand"><span class="brand-mark">N</span><span>Nexo<small>PERSONAS</small></span></div>
    <nav aria-label="Navegación principal">
        <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>◈</span> Vista general</a>
        <a class="nav-item {{ request()->routeIs('resources.*', 'people.index', 'people.show', 'machinery.*', 'vehicles.*') ? 'active' : '' }}" href="{{ route('resources.index') }}"><span>▤</span> Inventario de Recursos</a>
        <a class="nav-item {{ request()->routeIs('cost-centers.*') ? 'active' : '' }}" href="{{ route('cost-centers.index') }}"><span>▦</span> Centros de coste</a>
        <a class="nav-item {{ request()->routeIs('movements.*') ? 'active' : '' }}" href="{{ route('movements.index') }}"><span>↔</span> Movimientos</a>
        <a class="nav-item {{ request()->routeIs('assistant.*') ? 'active' : '' }}" href="{{ route('assistant.index') }}"><span>✧</span> Asistente de gestión</a>
    </nav>
    <div class="sidebar-help"><span>?</span><div><strong>¿Necesitas ayuda?</strong><small>Centro de soporte</small></div></div>
    <div class="profile"><div class="avatar">JP</div><div><strong>José Puebla</strong><small>Gerente general</small></div><button aria-label="Opciones">⋮</button></div>
</aside>
<label class="sidebar-backdrop" for="mobile-menu-toggle" aria-label="Cerrar menú"></label>
