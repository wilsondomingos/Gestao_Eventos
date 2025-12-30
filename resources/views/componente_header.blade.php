<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Thay Eventos | Aluguer de Brinquedos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; }
    </style>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside class="w-64 bg-gradient-to-b from-indigo-600 to-purple-600 text-white hidden md:flex flex-col">

        <!-- Logo -->
       
<div class="p-6 text-center border-b border-white/20 bg-white">
    <h1 class="flex justify-center items-center">
        <img src="/img/logo-removebg-preview.png" alt="Logotipo" class="w-48">
    </h1>
</div>
        <!-- Menu -->
        <nav class="flex-1 px-4 py-6 space-y-2">

            <a href="{{ asset('/') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/20 transition">
                <i class="fa-solid fa-gauge-high text-yellow-300"></i>
                <span class="font-semibold">Painel</span>
            </a>

            
                <div class="mt-6">
                    @if(Auth::user()->acesso_id == 1)
                    <p class="text-xs uppercase text-white/60 mb-2 px-4">Administração</p>

                    <a href="{{ asset('utilizador') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/20 transition">
                        <i class="fa-solid fa-user text-pink-300"></i>
                        <span>Utilizadores</span>
                    </a>
                     @endif
                    <a href="{{ route('Relatorio') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/20 transition">
                        <i class="fa-solid fa-file-pdf text-red-300"></i>
                        <span>Relatórios</span>
                    </a>
                </div>
        

        </nav>
    </aside>

    <!-- ================= CONTEÚDO ================= -->
    <div class="flex-1 flex flex-col">

        <!-- ================= TOPBAR ================= -->
        <header class="bg-white shadow flex items-center justify-between px-6 py-4">

            <h2 class="text-lg font-bold text-gray-700">
                Painel de Gestão
            </h2>

            @guest
                <a href="{{ route('login') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-xl">
                    Login
                </a>
            @else
                <div class="relative group">
                    <button class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-user text-2xl text-indigo-600"></i>
                        <span class="font-semibold text-gray-700">
                            {{ Auth::user()->name }}
                        </span>
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </button>

                    <div class="absolute right-0 mt-2 w-40 bg-white rounded-xl shadow hidden group-hover:block">
                        <a href="{{ route('perfil') }}"
                           class="block px-4 py-2 hover:bg-gray-100 rounded-t-xl">
                            Perfil
                        </a>
                        <a href="{{ route('logout') }}"
                           class="block px-4 py-2 hover:bg-gray-100 text-red-600 rounded-b-xl"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Sair
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            @endguest

        </header>
