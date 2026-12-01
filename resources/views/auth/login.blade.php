<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Intranet & Backoffice | CRM Inmobiliario España</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 selection:bg-amber-500 selection:text-white" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    <div class="max-w-md w-full space-y-6">
        <!-- Logo / Cabecera -->
        <div class="text-center space-y-2">
            <div class="w-12 h-12 bg-slate-900 rounded-lg mx-auto flex items-center justify-center text-amber-400 font-bold text-2xl shadow-lg" style="font-family: 'Playfair Display', serif;">
                S
            </div>
            <h1 class="text-2xl font-bold text-slate-900" style="font-family: 'Playfair Display', serif;">
                CRM Inmobiliario España
            </h1>
            <p class="text-xs text-slate-500">Backoffice Privado de Gestión de Agencia & Operaciones</p>
        </div>

        <!-- Tarjeta de Login -->
        <div class="bg-white p-8 rounded-xl shadow-xl border border-slate-200 space-y-6">
            @if($errors->any())
                <div class="p-3 rounded bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Correo Electrónico</label>
                    <input type="email" name="email" value="{{ old('email', 'director@salamancaluxury.es') }}" required class="w-full bg-slate-50 border border-slate-300 rounded-md px-3 py-2 text-sm text-slate-800 focus:outline-hidden focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Contraseña</label>
                    <input type="password" name="password" value="password" required class="w-full bg-slate-50 border border-slate-300 rounded-md px-3 py-2 text-sm text-slate-800 focus:outline-hidden focus:border-amber-500">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center space-x-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded text-amber-500 focus:ring-0">
                        <span>Recordar sesión</span>
                    </label>
                    <a href="#" class="text-amber-600 hover:underline">¿Olvidó contraseña?</a>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-md bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs uppercase tracking-wider transition duration-200 shadow-md">
                    Iniciar Sesión
                </button>
            </form>

            <!-- Acceso Rápido Demo -->
            <div class="pt-4 border-t border-slate-200">
                <span class="block text-[11px] font-bold uppercase text-slate-400 mb-2.5 text-center">Acceso Rápido de Demostración (1 Clic)</span>
                <div class="space-y-2">
                    @foreach($demoUsers as $du)
                        <form action="{{ route('login.quick', $du->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-between p-2 rounded border border-slate-200 hover:border-amber-400 hover:bg-amber-50/50 transition text-left text-xs">
                                <div>
                                    <strong class="text-slate-800 block">{{ $du->name }}</strong>
                                    <span class="text-slate-500 text-[10px]">{{ $du->email }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-[10px] font-semibold text-slate-600">
                                    {{ ucfirst(str_replace('_', ' ', $du->role)) }}
                                </span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="text-center text-xs text-slate-400">
            <a href="{{ route('portal.home') }}" class="hover:text-slate-600">&larr; Volver al Portal Público</a>
        </div>
    </div>

</body>
</html>

