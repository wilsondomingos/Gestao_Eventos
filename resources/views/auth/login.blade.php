<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Thay Eventos | Aluguer de Brinquedos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;700;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>

<body
    class="min-h-screen bg-gradient-to-br from-pink-400 via-purple-400 to-indigo-500 flex items-center justify-center px-4">

    <!-- Card principal -->
    <div
        class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- Lado Esquerdo (apenas tablet+PC) -->
        <div
            class="hidden md:flex flex-col justify-center p-10 bg-gradient-to-br from-indigo-500 to-purple-600 text-white">
            <h1 class="text-4xl font-black mb-4">🎉 Brinque Mais!</h1>
            <hr class="border-white/50 mb-4">
            <p class="text-base leading-relaxed">
                Alugamos brinquedos para festas infantis, eventos recreativos,
                aniversários, pintura facial, teatro de fantoches e muito mais.
            </p>
        </div>

        <!-- Lado Direito -->
        <div class="p-6 sm:p-8 md:p-10">

            <!-- Logo -->
            <div class="text-center mb-6">
                <img
                    src="/img/logo-removebg-preview.png"
                    alt="Logotipo"
                    class="mx-auto w-32 sm:w-40 md:w-48">
                <p class="text-xs sm:text-sm text-gray-500 mt-3">
                    Sistema de Aluguer de Brinquedos
                </p>
            </div>

            <h2 class="text-center text-base sm:text-lg font-bold text-gray-700 mb-6">
                Entrar na sua conta
            </h2>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="Email"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm sm:text-base">
                    @error('email')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Senha -->
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">
                        Senha
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="********"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm sm:text-base">
                    @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lembrar -->
                <div class="flex items-center text-sm">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        {{ old('remember') ? 'checked' : '' }}
                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <label for="remember" class="ml-2 text-gray-600">
                        Lembrar-me
                    </label>
                </div>

                <!-- Botão -->
                <button
                    type="submit"
                    class="w-full py-3 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition duration-300 text-sm sm:text-base">
                    Entrar
                </button>
            </form>
        </div>
    </div>

</body>
</html>
