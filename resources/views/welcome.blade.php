<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>School Route Tracker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main>
        <section class="sr-hero">
            <nav class="sr-hero-nav">
                <a class="sr-brand" href="{{ route('home') }}"><img src="{{ asset('images/school-route-tracker-logo.jpeg') }}" alt="Logo"><span>School Route<br><strong>Tracker</strong></span></a>
                <div class="sr-hero-nav-links">
                    <a href="#beneficios">Beneficios</a><a href="#como-funciona">Cómo funciona</a>
                    @auth <a href="{{ route('dashboard') }}">Mi panel</a> @else <a href="{{ route('login') }}">Iniciar sesión</a> @endauth
                </div>
            </nav>
            <div class="sr-hero-content">
                <div>
                    <p class="sr-eyebrow">TRANSPORTE ESCOLAR ORGANIZADO</p>
                    <h1>El recorrido escolar,<br><span>siempre claro.</span></h1>
                    <p class="sr-hero-copy">Conectamos estudiantes, acudientes, conductores y monitores con una gestión sencilla de cada recorrido.</p>
                    <div class="sr-hero-actions">@auth <a class="sr-primary" href="{{ route('dashboard') }}">Ir a mi panel →</a> @else <a class="sr-primary" href="{{ route('register') }}">Crear una cuenta →</a><a class="sr-quiet" href="{{ route('login') }}">Ya tengo cuenta</a> @endauth</div>
                    <p class="mt-7 text-sm text-blue-100"><span class="mr-2 inline-block h-2 w-2 rounded-full bg-green-400"></span> Un espacio organizado para toda la comunidad escolar</p>
                </div>
                <aside class="sr-route-preview" aria-label="Vista previa de una ruta escolar">
                    <div class="sr-preview-top"><span>RECORRIDO ESCOLAR</span><span class="sr-live">● Ruta activa</span></div>
                    <div class="sr-route-map"><i class="sr-stop a"></i><i class="sr-stop b"></i><i class="sr-stop c"></i></div>
                    <div class="sr-preview-info"><div><small>Ruta</small><b>Suba · IDEMAG</b></div><div><small>Estado</small><b class="text-green-700">En recorrido</b></div></div>
                </aside>
            </div>
        </section>
        <section id="beneficios" class="sr-section"><div class="sr-section-inner"><div class="sr-section-title"><p class="sr-eyebrow text-blue-600">TODO EN UN SOLO LUGAR</p><h2>Una plataforma para toda la comunidad</h2><p>Las acciones cambian según el rol, manteniendo la información organizada y segura.</p></div><div class="sr-benefits"><article class="sr-benefit"><span class="sr-number">01</span><h3>Rutas organizadas</h3><p>Administra conductores, monitores, recorridos y asignaciones desde un panel unificado.</p></article><article class="sr-benefit"><span class="sr-number">02</span><h3>Asistencia visible</h3><p>Registra presentes y ausentes por ruta para dar seguimiento a cada jornada.</p></article><article class="sr-benefit"><span class="sr-number">03</span><h3>Comunicación directa</h3><p>Gestiona solicitudes y novedades de toda la comunidad escolar.</p></article></div></div></section>
        <section id="como-funciona" class="sr-section sr-section-alt"><div class="sr-section-inner"><div class="sr-section-title"><p class="sr-eyebrow text-blue-600">EMPIEZA EN MINUTOS</p><h2>Así funciona School Route Tracker</h2></div><div class="sr-benefits"><article class="sr-benefit"><span class="sr-number">1</span><h3>Registra tu cuenta</h3><p>Elige tu perfil y completa la información solicitada.</p></article><article class="sr-benefit"><span class="sr-number">2</span><h3>Accede a tu panel</h3><p>Consulta las acciones disponibles de acuerdo con tu rol.</p></article><article class="sr-benefit"><span class="sr-number">3</span><h3>Mantén todo al día</h3><p>Gestiona datos, asistencia, ausencias y solicitudes.</p></article></div></div></section>
        <section class="sr-cta"><h2>Empieza a organizar tus rutas.</h2><p>Crea tu cuenta y centraliza la gestión del transporte escolar.</p><a class="sr-primary" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ auth()->check() ? 'Ir a mi panel' : 'Comenzar registro' }} →</a></section>
    </main>
</body>
</html>
