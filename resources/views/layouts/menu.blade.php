<nav>
    <a href="{{ route('convocatorias.index') }}">Convocatorias</a>
    @guest
        | <a href="{{ route('login') }}">Iniciar sesión</a>
        | <a href="{{ route('registro') }}">Registrarse</a>
    @endguest
    @auth
        @if (auth()->user()->rol === 'admin')
            | <a href="{{ route('admin.panel') }}">Panel admin</a>
        @endif
        @if (auth()->user()->rol === 'voluntario')
            | <a href="{{ route('postulaciones.mias') }}">Mis postulaciones</a>
        @endif
        | <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    @endauth
</nav>
<hr>