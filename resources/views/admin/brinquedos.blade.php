<body class="flex flex-col min-h-screen">

    @component('componente_header')
    @endcomponent

    <!-- CONTEÚDO PRINCIPAL -->
    <div class="flex-grow min-h-screen bg-gray-100 px-4 sm:px-6 py-6" x-data="{ openAdd:false, openEdit:null }">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-horse text-indigo-600"></i>
                Brinquedos
            </h1>

            <button @click="openAdd=true" class="inline-flex items-center gap-2
                       bg-indigo-600 text-white
                       px-5 py-2.5 rounded-lg
                       shadow hover:bg-indigo-700 transition">
                <i class="fa-solid fa-circle-plus"></i>
                Novo Brinquedo
            </button>
        </div>

        {{-- FLASH --}}
        @include('flash::message')

        {{-- DESKTOP TABLE --}}
        <div class="hidden sm:block bg-white rounded-xl shadow">
            <table class="w-full text-sm">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-5 py-3 text-left">#</th>
                        <th class="px-5 py-3 text-left">Nome</th>
                        <th class="px-5 py-3 text-left">Quantidade</th>
                        <th class="px-5 py-3 text-left">Preço</th>
                        <th class="px-5 py-3 text-center">Ações</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($item ?? [] as $it)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">{{ $it->id }}</td>
                        <td class="px-5 py-3 font-medium text-gray-800">
                            {{ $it->nome_item }}
                        </td>
                        <td class="px-5 py-3">{{ $it->quantidade }}</td>
                        <td class="px-5 py-3">{{ $it->preco_pacote ?? '0.00' }}</td>
                        <td class="px-5 py-3 text-center">
                            <button @click="openEdit={{ $it->id }}" class="text-indigo-600 hover:text-indigo-800">
                                <i class="fa-solid fa-pen-to-square text-lg"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- MOBILE CARDS --}}
        <div class="sm:hidden grid gap-4">
            @foreach($item ?? [] as $it)
            <div class="bg-white rounded-xl shadow p-4">
                <div class="flex justify-between items-center mb-2">
                    <h2 class="font-semibold text-gray-800">
                        {{ $it->nome_item }}
                    </h2>

                    <button @click="openEdit={{ $it->id }}" class="text-indigo-600">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                </div>

                <p class="text-sm text-gray-600">
                    Quantidade: <span class="font-bold text-gray-800">{{ $it->quantidade }}</span>
                </p>
                <p class="text-sm text-gray-600">
                    Preço: <span class="font-bold text-gray-800">{{ $it->preco ?? '0.00' }}</span>
                </p>
            </div>
            @endforeach
        </div>

        {{-- MODAL ADD --}}
        <div x-show="openAdd" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">

                <h2 class="text-lg font-semibold mb-4">
                    Registar Brinquedo
                </h2>

                <form method="POST" action="{{ asset('register_brinquedos') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Nome do Brinquedo *</label>
                        <input type="text" name="nome_bringuedo" required placeholder="Informe o nome"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Quantidade</label>
                        <input type="number" name="quantidade" placeholder="0"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Preço</label>
                        <input type="text" name="preco" placeholder="0.00 KZ"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Imagem</label>
                        <input type="file" name="imagem"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="openAdd=false"
                            class="px-4 py-2 bg-gray-300 rounded-lg">Cancelar</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Registar</button>
                    </div>
                </form>
            </div>
        </div>

      {{-- MODAL EDIT --}}
@foreach($item ?? [] as $it)
<div x-show="openEdit === {{ $it->id }}" x-cloak
     class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-xl rounded-xl shadow-lg p-6">

        <h2 class="text-lg font-semibold mb-4">
            Editar Brinquedo
        </h2>

        <form method="POST" action="{{ asset('editar_brinquedo') }}/{{ $it->id }}"
              enctype="multipart/form-data">
            @csrf

            {{-- Imagem atual --}}
            @if(!empty($it->imagem))
            <div class="mb-4 flex justify-center">
                <img src="{{ asset('storage/brinquedos/' . $it->imagem) }}" alt="Imagem do Brinquedo"
                     class="w-48 h-48 object-cover rounded-lg border">
            </div>
            @endif

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nome</label>
                <input type="text" name="nome_bringuedo" required value="{{ $it->nome_item }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Quantidade</label>
                <input type="number" name="quantidade" required value="{{ $it->quantidade }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Preço</label>
                <input type="text" name="preco" value="{{ $it->preco ?? '' }}" placeholder="0.00 KZ"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Alterar Imagem</label>
                <input type="file" name="imagem" class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" @click="openEdit=null" class="px-4 py-2 bg-gray-300 rounded-lg">
                    Cancelar
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                    Salvar
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach



    </div>

    @component('componente_footer')
    @endcomponent

</body>