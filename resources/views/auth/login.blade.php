<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | NovaStay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
    <x-flash-messages />

    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/bg-login.jpg') }}');" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-slate-950/75" aria-hidden="true"></div>

        <div class="relative w-full max-w-md">
            <div class="mb-7 flex items-center justify-center gap-3 text-white">
                <span class="flex size-11 items-center justify-center rounded-xl bg-amber-500 shadow-lg shadow-black/20">
                    <x-app-logo-icon class="size-6 fill-current text-white" />
                </span>
                <div>
                    <p class="text-xl font-bold tracking-tight">NovaStay</p>
                    <p class="text-xs font-medium tracking-wide text-slate-300">Gestión hotelera</p>
                </div>
            </div>

            <section class="rounded-2xl border border-white/70 bg-white p-6 shadow-2xl shadow-slate-950/30 sm:p-9" aria-labelledby="titulo-acceso">
                @guest
                    <h1 id="titulo-acceso" class="text-2xl font-bold tracking-tight text-slate-900">Iniciar sesión</h1>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Selecciona tu tipo de cuenta e ingresa tus datos.</p>

                    <form action="{{ route('login') }}" method="POST" class="mt-7 space-y-5">
                        @csrf
                        <fieldset>
                            <legend class="mb-2 text-sm font-semibold text-slate-700">Tipo de cuenta</legend>
                            <div class="grid grid-cols-2 gap-2 rounded-xl bg-slate-100 p-1">
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="clientes" class="peer sr-only" @checked(old('role', 'clientes') === 'clientes')>
                                    <span class="block rounded-lg px-3 py-2.5 text-center text-sm font-semibold text-slate-500 transition peer-checked:bg-white peer-checked:text-slate-900 peer-checked:shadow-sm peer-focus-visible:ring-2 peer-focus-visible:ring-amber-500">Cliente</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="personal" class="peer sr-only" @checked(old('role') === 'personal')>
                                    <span class="block rounded-lg px-3 py-2.5 text-center text-sm font-semibold text-slate-500 transition peer-checked:bg-white peer-checked:text-slate-900 peer-checked:shadow-sm peer-focus-visible:ring-2 peer-focus-visible:ring-amber-500">Trabajador</span>
                                </label>
                            </div>
                        </fieldset>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Correo electrónico</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20" placeholder="nombre@correo.com">
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="password" class="text-sm font-semibold text-slate-700">Contraseña</label>
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-amber-700 hover:text-amber-800">¿Olvidaste tu contraseña?</a>
                            </div>
                            <input id="password" type="password" name="password" autocomplete="current-password" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                        </div>

                        @if ($errors->any())
                            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            Recordarme
                        </label>

                        <button type="submit" class="w-full rounded-xl bg-amber-500 px-4 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-amber-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-600 focus-visible:ring-offset-2">Iniciar sesión</button>
                    </form>

                    <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">¿Eres cliente nuevo? <a href="{{ route('register') }}" class="font-semibold text-amber-700 hover:text-amber-800">Regístrate</a></p>
                @else
                    <h1 id="titulo-acceso" class="text-2xl font-bold tracking-tight text-slate-900">Hola, {{ auth()->user()->name }}</h1>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Tu sesión está activa.</p>

                    @php
                        $destino = match (true) {
                            auth()->user()->hasRole('cliente') => route('mis-reservaciones'),
                            auth()->user()->can('dashboard.ver') => route('dashboard'),
                            auth()->user()->can('reservaciones.ver') => route('reservaciones'),
                            auth()->user()->can('checkin_checkout.ver') => route('checkin-checkout'),
                            auth()->user()->can('limpieza.ver') => route('limpieza'),
                            default => null,
                        };
                    @endphp
                    @if ($destino)
                        <a href="{{ $destino }}" class="mt-7 block rounded-xl bg-amber-500 px-4 py-3.5 text-center text-sm font-bold text-white transition hover:bg-amber-600">Ir a mi panel</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="mt-4 text-center">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Cerrar sesión</button>
                    </form>
                @endguest
            </section>
        </div>
    </main>
</body>
</html>
