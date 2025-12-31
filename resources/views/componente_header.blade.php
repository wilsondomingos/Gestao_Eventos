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

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; }
    </style>
</head>

<body class="bg-gray-100">

<!-- OVERLAY (mobile) -->
<div id="overlay"
     class="fixed inset-0 bg-black/50 z-40 hidden md:hidden"
     onclick="toggleMenu()"></div>

<div class="min-h-screen flex">

    <!-- ================= SIDEBAR ================= -->
    <aside id="sidebar"
        class="
        fixed md:relative
        inset-y-0 left-0 z-50
        w-64
        bg-gradient-to-b from-indigo-600 to-purple-600 text-white
        transform -translate-x-full md:translate-x-0
        transition-transform duration-300
        flex flex-col
        ">

        <!-- Logo -->
        <div class="p-6 text-center border-b border-white/20 bg-white">
            <img src="/img/logo-removebg-preview.png" alt="Logotipo" class="w-40 mx-auto">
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
        <header class="bg-white shadow flex items-center justify-between px-4 md:px-6 py-4">

            <!-- Botão hambúrguer (mobile) -->
            <button onclick="toggleMenu()" class="md:hidden text-2xl text-indigo-600">
                <i class="fa-solid fa-bars"></i>
            </button>

            <h2 class="text-lg font-bold text-gray-700">
                Painel de Gestão
            </h2>

            @guest
                <a href="{{ route('login') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-xl">
                    Login
                </a>
            @else
               <div x-data="{ open: false }" class="relative">
    <button @mouseenter="open = true" @mouseleave="open = false" class="flex items-center gap-2">
        <i class="fa-solid fa-circle-user text-2xl text-indigo-600"></i>
        <span class="font-semibold text-gray-700 hidden sm:block">{{ Auth::user()->name }}</span>
        <i class="fa-solid fa-chevron-down text-sm"></i>
    </button>

    <div x-show="open" @mouseenter="open = true" @mouseleave="open = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform -translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform -translate-y-2"
         class="absolute right-0 mt-2 w-40 bg-white rounded-xl shadow">
        <a href="{{ route('perfil') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-t-xl">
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

        <!-- CONTEÚDO DA PÁGINA -->
        <main class="p-6">
            <!-- Aqui entra o teu conteúdo -->
        </main>



<!-- JS -->
<script>
    function toggleMenu() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>

</body>
</html>
