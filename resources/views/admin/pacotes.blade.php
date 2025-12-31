@component('componente_header')
@endcomponent
<div x-data="{
    openAdd: false,
    openViewId: null,
    openEditId: null
}" class="min-h-screen bg-gray-100 px-4 sm:px-6 py-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
            Pacotes de Brinquedos
        </h1>

        <button @click="openAdd = true"
            class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
            <i class="fa-solid fa-circle-plus"></i>
            Novo Pacote
        </button>
    </div>

    <!-- FLASH -->
    @include('flash::message')

    <!-- ================= MODAL ADD ================= -->
    <div x-show="openAdd" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-xl sm:max-w-2xl rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-lg font-semibold mb-4">
                Registar Pacote de Brinquedos
            </h2>

            <form method="POST" action="{{ asset('register_Pacotes_brinquedos') }}">
                @csrf

                <!-- Nome -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nome do Pacote *
                    </label>
                    <input type="text" name="nome_pacote_bringuedo" required
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400">
                </div>

                <!-- Preço -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Preço do Pacote
                    </label>
                    <input type="number" name="preco_pacote_bringuedo" required
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400">
                </div>

                <!-- Brinquedos -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Brinquedos
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-72 overflow-y-auto">
                        @foreach($item as $it)
                        <label class="flex gap-2 p-2 border rounded-lg bg-gray-50 hover:bg-gray-100 cursor-pointer">
                            <input type="checkbox" name="Brinquedos[]" value="{{ $it->id }}"
                                class="mt-1 h-4 w-4 text-indigo-600 rounded">

                            @if(!empty($it->imagem))
                            <img src="{{ asset('storage/brinquedos/' . $it->imagem) }}"
                                class="w-12 h-12 rounded object-cover border">
                            @else
                            <div
                                class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-400">
                                Sem imagem
                            </div>
                            @endif

                            <div class="text-sm">
                                <p class="font-medium">{{ $it->nome_item }}</p>
                                <p class="text-xs text-gray-500">Qtd: {{ $it->quantidade }}</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Botões -->
                <div class="flex justify-end gap-3">
                    <button type="button" @click="openAdd=false"
                        class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Registar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MOBILE CARDS ================= -->
    <div class="space-y-4 md:hidden">
        @foreach($Pacotes as $Pacote)
        <div class="bg-white rounded-xl shadow p-4">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500">#{{ $Pacote->id }}</span>
                <span class="font-bold text-indigo-600">
                    {{ number_format($Pacote->preco_pacote,2,",",".") }} KZ
                </span>
            </div>

            <p class="font-semibold text-gray-800 mt-2">
                {{ $Pacote->nome_pacote }}
            </p>

            <div class="flex gap-6 mt-3 text-sm">
                <button @click="openViewId = {{ $Pacote->id }}" class="text-indigo-600 flex gap-1">
                    <i class="fa-solid fa-eye"></i> Ver
                </button>
                <button @click="openEditId = {{ $Pacote->id }}" class="text-indigo-600 flex gap-1">
                    <i class="fa-solid fa-pen-to-square"></i> Editar
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <!-- ================= DESKTOP TABLE ================= -->
    <div class="hidden md:block bg-white rounded-xl shadow overflow-x-auto mt-6">
        <table class="w-full text-sm divide-y divide-gray-200">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="px-4 py-3">Nº</th>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Preço</th>
                    <th class="px-4 py-3 text-center">Ver</th>
                    <th class="px-4 py-3 text-center">Editar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($Pacotes as $Pacote)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $Pacote->id }}</td>
                    <td class="px-4 py-3">{{ $Pacote->nome_pacote }}</td>
                    <td class="px-4 py-3">
                        {{ number_format($Pacote->preco_pacote,2,",",".") }} KZ
                    </td>
                    <td class="px-4 py-3 text-center">
                        <button @click="openViewId = {{ $Pacote->id }}" class="text-indigo-600">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <button @click="openEditId = {{ $Pacote->id }}" class="text-indigo-600">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </td>
                </tr>


                {{-- MODAL VIEW --}}
                <div x-show="openViewId === {{ $Pacote->id }}" x-cloak
                    class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

                    <div class="bg-white w-full max-w-2xl rounded-xl shadow-lg p-6">

                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold">
                                Itens do Pacote
                            </h2>

                            <button @click="openViewId = null" class="text-gray-500 hover:text-red-600 text-xl">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-80 overflow-y-auto">

                            @foreach($item as $it)
                            @foreach($Pacote_item as $pacote_item)
                            @if($Pacote->id == $pacote_item->pacote_id && $it->id == $pacote_item->item_id)

                            <div class="flex items-center gap-3 p-2 border rounded-lg bg-gray-50">

                                {{-- Imagem --}}
                                @if(!empty($it->imagem))
                                <img src="{{ asset('storage/brinquedos/' . $it->imagem) }}"
                                    class="w-16 h-16 object-cover rounded-lg border">
                                @else
                                <div
                                    class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs">
                                    Sem imagem
                                </div>
                                @endif

                                {{-- Info --}}
                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ $it->nome_item }}
                                    </p>
                                    <p class="text-gray-600 text-sm">
                                        Quantidade: {{ $it->quantidade }}
                                    </p>
                                </div>
                            </div>

                            @endif
                            @endforeach
                            @endforeach

                        </div>

                        <div class="flex justify-end mt-4">
                            <button @click="openViewId = null"
                                class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                                Fechar
                            </button>
                        </div>

                    </div>
                </div>



                {{-- MODAL EDIT --}}
                <div x-show="openEditId === {{ $Pacote->id }}" x-cloak
                    class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

                    <div class="bg-white w-full max-w-2xl rounded-xl shadow-lg p-6">

                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold">
                                Editar Pacote
                            </h2>

                            <button @click="openEditId = null" class="text-gray-500 hover:text-red-600 text-xl">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <form method="POST" action="{{ asset('editar_Pacotes_brinquedos') }}/{{ $Pacote->id }}">
                            @csrf

                            {{-- Nome --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-1">
                                    Nome do Pacote
                                </label>
                                <input type="text" name="nome_pacote_bringuedo" value="{{ $Pacote->nome_pacote }}"
                                    required
                                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400">
                            </div>

                            {{-- Preço --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-1">
                                    Preço do Pacote
                                </label>
                                <input type="number" name="preco_pacote_bringuedo" value="{{ $Pacote->preco_pacote }}"
                                    required
                                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400">
                            </div>

                            {{-- Brinquedos --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-2">
                                    Brinquedos
                                </label>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-80 overflow-y-auto">

                                    @foreach($item as $it)
                                    <label class="flex gap-2 p-2 border rounded-lg bg-gray-50 cursor-pointer">

                                        <input type="checkbox" name="Brinquedos[]" value="{{ $it->id }}"
                                            @if($Pacote->item->contains($it)) checked @endif
                                        class="mt-1 h-4 w-4 text-indigo-600">

                                        @if(!empty($it->imagem))
                                        <img src="{{ asset('storage/brinquedos/' . $it->imagem) }}"
                                            class="w-12 h-12 object-cover rounded-lg border">
                                        @else
                                        <div
                                            class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs">
                                            Sem imagem
                                        </div>
                                        @endif

                                        <div class="text-sm">
                                            <p class="font-medium">{{ $it->nome_item }}</p>
                                            <p class="text-xs text-gray-600">
                                                Qtd: {{ $it->quantidade }}
                                            </p>
                                        </div>

                                    </label>
                                    @endforeach

                                </div>
                            </div>

                            {{-- Botões --}}
                            <div class="flex justify-end gap-3 mt-4">
                                <button type="button" @click="openEditId = null"
                                    class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                                    Cancelar
                                </button>

                                <button type="submit"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                    Salvar
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ================= MODAIS VIEW & EDIT ================= -->
    <!-- (Mantêm exatamente como os teus, já são responsivos) -->

</div>


@component('componente_footer')
@endcomponent