<nav class="sr-nav">
    <div class="sr-nav-inner">
        <a class="sr-brand" href="{{ route('dashboard') }}"><img src="{{ asset('images/school-route-tracker-logo.jpeg') }}" alt="Logo"><span>School Route<br><strong>Tracker</strong></span></a>
        <div class="sr-nav-links">
            <a class="{{ request()->routeIs('dashboard') ? 'sr-active' : '' }}" href="{{ route('dashboard') }}">Panel</a>
            @if(Auth::user()->role === 'administrator')
                <a class="{{ request()->routeIs('routes.*') ? 'sr-active' : '' }}" href="{{ route('routes.index') }}">Rutas</a><a href="{{ route('routes.create') }}">Nueva ruta</a><a class="{{ request()->routeIs('assignments.*') ? 'sr-active' : '' }}" href="{{ route('assignments.index') }}">Asignaciones</a><a class="{{ request()->routeIs('attendance.*') ? 'sr-active' : '' }}" href="{{ route('attendance.index') }}">Asistencia</a><a href="{{ route('absences.monitor') }}">Ausencias</a><a class="{{ request()->routeIs('developments.*') ? 'sr-active' : '' }}" href="{{ route('developments.index') }}">Novedades</a><a class="{{ request()->routeIs('requests.*') ? 'sr-active' : '' }}" href="{{ route('requests.index') }}">Solicitudes</a><a class="{{ request()->routeIs('community.*') ? 'sr-active' : '' }}" href="{{ route('community.index') }}">Comunidad</a><a href="{{ route('reports.routes.pdf') }}">Reporte PDF</a>
            @elseif(Auth::user()->role === 'guardian')
                <a class="{{ request()->routeIs('students.*') ? 'sr-active' : '' }}" href="{{ route('students.index') }}">Mis estudiantes</a><a href="{{ route('absences.index') }}">Avisar ausencia</a><a class="{{ request()->routeIs('requests.*') ? 'sr-active' : '' }}" href="{{ route('requests.index') }}">Solicitudes</a>
            @elseif(Auth::user()->role === 'monitor')
                <a class="{{ request()->routeIs('attendance.*') ? 'sr-active' : '' }}" href="{{ route('attendance.index') }}">Asistencia</a><a href="{{ route('absences.monitor') }}">Ausencias</a><a class="{{ request()->routeIs('developments.*') ? 'sr-active' : '' }}" href="{{ route('developments.index') }}">Novedades</a><a class="{{ request()->routeIs('requests.*') ? 'sr-active' : '' }}" href="{{ route('requests.index') }}">Solicitudes</a>
            @elseif(Auth::user()->role === 'driver')
                <a class="{{ request()->routeIs('vehicle.*') ? 'sr-active' : '' }}" href="{{ route('vehicle.edit') }}">Mi vehículo</a><a class="{{ request()->routeIs('requests.*') ? 'sr-active' : '' }}" href="{{ route('requests.index') }}">Solicitudes</a>
            @elseif(Auth::user()->role === 'student')
                <a class="{{ request()->routeIs('student.portal') ? 'sr-active' : '' }}" href="{{ route('student.portal') }}">Mi ruta</a>
            @endif
        </div>
        <div class="sr-user"><a href="{{ route('profile.edit') }}">{{ Auth::user()->name }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Salir</button></form></div>
    </div>
</nav>
