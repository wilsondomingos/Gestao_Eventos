@component('componente_header')
@endcomponent

<!-- Alpine.js para modais -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div class="p-4">

    <!-- Cabeçalho -->
    <div x-data="{ openAdd: false }">

        <!-- Cabeçalho -->
        <div class="flex justify-between items-center mb-4">
            <h4 class="text-2xl font-semibold">Eventos</h4>
            <button @click="openAdd = true" class="text-blue-600 hover:text-blue-800">
                <i class="fa-solid fa-circle-plus fa-2xl"></i>
            </button>
        </div>
        <!-- Flash messages -->
        <div class="mb-4">
            @include('flash::message')
        </div>
        <!-- Modal Adicionar Evento -->
        <div x-data="eventoForm()" x-show="openAdd"
            class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50" x-cloak>
            <div class="bg-white w-full max-w-3xl rounded-lg shadow-lg p-6 relative overflow-y-auto max-h-[90vh]">

                <h5 class="text-lg font-semibold mb-4">Registar Eventos</h5>
                <button @click="openAdd = false"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-2xl">&times;</button>

                <form method="POST" action="{{ route('register_eventos') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- Tipo de Evento --}}
                        <div>
                            <label class="text-red-600">* Tipo de Evento</label>
                            <select x-model="tipo_id" name="tipo_id"
                                class="w-full border rounded px-3 py-2 @error('tipo_id') border-red-500 @enderror">
                                <option value="">Tipo de Evento</option>
                                @if(isset($tipo))
                                @foreach($tipo as $tp)
                                <option value="{{$tp->id}}" {{ old('tipo_id')==$tp->id ? 'selected' : '' }}>
                                    {{$tp->tipo_evento}}
                                </option>
                                @endforeach
                                @endif
                            </select>
                            @error('tipo_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Pacote --}}
                        {{-- Pacote --}}
                        <div>
                            <label class="text-red-600">* Pacote ou Brinquedos</label>
                            <select x-model="pacoteSelecionado" name="Pacote"
                                class="w-full border rounded px-3 py-2 @error('Pacote') border-red-500 @enderror"
                                :disabled="itensSelecionados.length > 0">
                                <option value="">Selecione o Pacote</option>
                                @if(isset($pacote))
                                @foreach($pacote as $p)
                                <option value="{{$p->id}}" {{ old('Pacote')==$p->id ? 'selected' : '' }}>
                                    {{$p->nome_pacote}}
                                </option>
                                @endforeach
                                @endif
                            </select>
                            @error('Pacote')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Brinquedos --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Brinquedos</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-80 overflow-y-auto">
                                @foreach($item as $it)
                                <label
                                    class="flex items-center gap-2 p-2 border rounded-lg bg-gray-50 hover:bg-gray-100 cursor-pointer transition duration-150">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 rounded border-gray-300"
                                        name="Brinquedos[]" value="{{$it->id}}" x-model="itensSelecionados"
                                        :disabled="pacoteSelecionado != ''">
                                    @if(!empty($it->imagem))
                                    <img src="{{ asset('storage/brinquedos/' . $it->imagem) }}"
                                        alt="{{ $it->nome_item }}" class="w-16 h-16 object-cover rounded-lg border">
                                    @else
                                    <div
                                        class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs">
                                        Sem imagem
                                    </div>
                                    @endif
                                    <div class="text-sm text-gray-800">
                                        <p class="font-medium">{{ $it->nome_item }}</p>
                                        <p class="text-gray-600 text-xs">Qtd: {{ $it->quantidade }}</p>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            @error('Brinquedos')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Cliente --}}
                        <div>
                            <label class="text-red-600">* Cliente</label>
                            <select name="Cliente"
                                class="w-full border rounded px-3 py-2 @error('Cliente') border-red-500 @enderror">
                                <option value="">Selecione o Cliente</option>
                                @if(isset($cliente))
                                @foreach($cliente as $c)
                                <option value="{{$c->id}}" {{ old('Cliente')==$c->id ? 'selected' : '' }}>
                                    {{$c->nome_cliente}} / {{$c->bi_cliente}}
                                </option>
                                @endforeach
                                @endif
                            </select>
                            @error('Cliente')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Datas e Horas --}}
                        <div>
                            <label class="text-red-600">* Data da Marcação</label>
                            <input type="date" name="data_marcacao" value="{{ old('data_marcacao') }}"
                                class="w-full border rounded px-3 py-2 @error('data_marcacao') border-red-500 @enderror">
                            @error('data_marcacao')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-red-600">* Data de Entrega</label>
                            <input type="date" name="data_entrega" value="{{ old('data_entrega') }}"
                                class="w-full border rounded px-3 py-2 @error('data_entrega') border-red-500 @enderror">
                            @error('data_entrega')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-red-600">* Hora da Marcação</label>
                            <input type="time" name="hora_marcacao" value="{{ old('hora_marcacao') }}"
                                class="w-full border rounded px-3 py-2 @error('hora_marcacao') border-red-500 @enderror">
                            @error('hora_marcacao')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="text-red-600">* Hora de Entrega</label>
                            <input type="time" name="hora_entrega" value="{{ old('hora_entrega') }}"
                                class="w-full border rounded px-3 py-2 @error('hora_entrega') border-red-500 @enderror">
                            @error('hora_entrega')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pagamentos --}}
                        <div>
                            <label class="text-red-600">* Primeira Parcela</label>
                            <input type="number" name="primeira_parcela" value="{{ old('primeira_parcela') }}"
                                class="w-full border rounded px-3 py-2 @error('primeira_parcela') border-red-500 @enderror">
                            @error('primeira_parcela')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label>Segunda Parcela</label>
                            <input type="number" name="segunda_parcela" value="{{ old('segunda_parcela') }}"
                                class="w-full border rounded px-3 py-2">
                        </div>

                        {{-- Informações adicionais --}}
                        <div>
                            <label>Nome do Contemplado</label>
                            <input type="text" name="Contemplado" value="{{ old('Contemplado') }}"
                                class="w-full border rounded px-3 py-2" placeholder="Nome do Contemplado">
                        </div>
                        <div>
                            <label>Quantidade de Crianças</label>
                            <input type="number" name="qtdCrianca" value="{{ old('qtdCrianca') }}"
                                class="w-full border rounded px-3 py-2" placeholder="Quantidade de Crianças">
                        </div>
                        <div>
                            <label>Tema do Evento</label>
                            <input type="text" name="tema_evento" value="{{ old('tema_evento') }}"
                                class="w-full border rounded px-3 py-2" placeholder="Tema do Evento">
                        </div>
                        <div>
                            <label>Nº Casa</label>
                            <input type="text" name="Casa" value="{{ old('Casa') }}"
                                class="w-full border rounded px-3 py-2" placeholder="Nº Casa">
                        </div>
                        <div>
                            <label>Bairro</label>
                            <input type="text" name="Bairro" value="{{ old('Bairro') }}"
                                class="w-full border rounded px-3 py-2" placeholder="Bairro">
                        </div>
                        <div>
                            <label>Cidade</label>
                            <input type="text" name="Cidade" value="{{ old('Cidade') }}"
                                class="w-full border rounded px-3 py-2" placeholder="Cidade">
                        </div>

                        <div class="md:col-span-2">
                            <label>Descrição</label>
                            <textarea name="descricao" rows="3" class="w-full border rounded px-3 py-2"
                                placeholder="Descrição do Evento">{{ old('descricao') }}</textarea>
                        </div>

                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Registar</button>
                        <button @click="openAdd = false" type="button"
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Fechar</button>
                    </div>

                </form>
            </div>
        </div>

        <script>
            function eventoForm() {
                return {
                    pacoteSelecionado: '',
                    itensSelecionados: [],
                    get qualquerItemSelecionado() {
                        return this.itensSelecionados.length > 0;
                    }
                }
            }
        </script>


        <!-- Tabela de eventos -->
        <div class="overflow-x-auto bg-white shadow rounded-lg p-4 mt-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Evento</th>
                        <th class="px-4 py-2">Data</th>
                        <th class="px-4 py-2">Hora</th>
                        <th class="px-4 py-2">Estado</th>
                        <th class="px-4 py-2">Valor</th>
                        <th class="px-4 py-2">Ver</th>
                        <th class="px-4 py-2">Recibo</th>
                        <th class="px-4 py-2">Contrato</th>

                        <th class="px-4 py-2">Finalizar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($eventos as $ev)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">{{$ev->tipo_evento}}</td>
                        <td class="px-4 py-2">{{ date("d-m-Y", strtotime($ev->data_aluguer)) }}</td>
                        <td class="px-4 py-2">{{ date("H:i", strtotime($ev->hora_aluguer)) }}</td>
                        <td class="px-4 py-2">@if($ev->estado==1) Primeira Parcela @elseif($ev->estado==2) Segunda
                            Parcela @endif</td>
                        <td class="px-4 py-2">{{number_format($ev->primeira_parcela + $ev->segunda_parcela,2,",",".")}}
                            KZ</td>

                        <!-- Botão Ver -->
                        <td class="px-4 py-2" x-data="{ openVer: false }">
                            <button @click="openVer = true"><i class="fa-solid fa-eye"></i></button>
                            <div x-show="openVer"
                                class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50"
                                x-cloak>
                                <div
                                    class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative overflow-y-auto max-h-[90vh]">
                                    <h5 class="text-lg font-semibold mb-4">Detalhes do Evento</h5>
                                    <button @click="openVer = false"
                                        class="absolute top-3 right-3 text-gray-500">&times;</button>

                                    <div class="space-y-2">
                                        <p><strong>Tema:</strong> {{$ev->tema_evento}}</p>
                                        <p><strong>Contemplado:</strong> {{$ev->nome_contemplado}}</p>
                                        <p><strong>Quantidade de Criança:</strong> {{$ev->quantidade_de_crianca}}</p>
                                        <p><strong>Cliente:</strong> {{$ev->nome_cliente}}</p>
                                        <p><strong>Endereço:</strong> {{$ev->casa_evento}}, {{$ev->bairro_evento}},
                                            {{$ev->cidade_evento}}</p>
                                        <p><strong>Descrição:</strong> {{$ev->descricao}}</p>
                                        <p><strong>Utilizador:</strong> {{$ev->name}}</p>

                                        {{-- Mostra Pacote se houver --}}
                                        @if(isset($ev->id_pacote))
                                        @if($ev->id_pacote)
                                        <p><strong>Pacote:</strong> {{$ev->nome_pacote}} - {{$ev->preco_pacote}} KZ</p>
                                        @endif
                                        @endif
                                        {{-- Mostra Itens se houver --}}
                                        @if(isset($ev->id_item))
                                        @if($ev->id_item )
                                        <div>
                                            <strong>Itens:</strong>
                                            <ul class="list-disc ml-6">

                                                <li>{{$ev->nome_item}} (Qtd: {{$ev->quantidade_item}}) -
                                                    {{$ev->preco_item ?? '0.00'}} KZ</li>

                                            </ul>
                                        </div>
                                        @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>


                        <!-- Botão Comprovativo PDF -->
                        <td class="px-4 py-2 text-center">
                            <a href="{{ asset('/comprovativo/'.$ev->id_evento) }}" target="_blank"
                                class="text-red-600 hover:text-red-800">
                                <i class="fa-solid fa-file-pdf fa-lg"></i>
                            </a>
                        </td>

                        <!-- Botão Contrato -->
                        <td class="px-4 py-2 text-center">
                            <a href="{{ asset('/contrato/'.$ev->id_evento) }}" target="_blank"
                                class="text-blue-600 hover:text-blue-800">
                                <i class="fa-solid fa-file-word fa-lg"></i>
                            </a>
                        </td>
                        <!-- Botão Finalizar -->
                        <td class="px-4 py-2" x-data="{ openEdit: false }">
                            @if(($ev->primeira_parcela + $ev->segunda_parcela) < $ev->preco_pacote)
                                <button @click="openEdit = true"><i class="fa-solid fa-pen"></i></button>
                                <div x-show="openEdit"
                                    class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50"
                                    x-cloak>
                                    <div
                                        class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative overflow-y-auto max-h-[90vh]">
                                        <h5 class="text-lg font-semibold mb-4">Finalizar Evento</h5>
                                        <button @click="openEdit = false"
                                            class="absolute top-3 right-3 text-gray-500">&times;</button>
                                        <form method="POST"
                                            action="{{ asset('finalizar_eventos') }}/{{$ev->id_evento}}">
                                            @csrf
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label>Primeira Parcela</label>
                                                    <input type="number" name="primeira_parcela"
                                                        value="{{$ev->primeira_parcela}}"
                                                        class="w-full border rounded px-3 py-2" readonly>
                                                </div>
                                                <div>
                                                    <label>Segunda Parcela</label>
                                                    <input type="number" name="segunda_parcela"
                                                        value="{{ old('segunda_parcela') }}"
                                                        class="w-full border rounded px-3 py-2">
                                                </div>
                                            </div>
                                            <div class="flex justify-end gap-2 mt-4">
                                                <button type="submit"
                                                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Finalizar</button>
                                                <button @click="openEdit = false" type="button"
                                                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Fechar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @else
                                <i class="fa-sharp fa-solid fa-check text-green-500 fa-2xl"></i>
                                @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Paginação -->
            <div class="mt-4">
                {{$eventos->links()}}
            </div>
        </div>
    </div>

    @component('componente_footer')
    @endcomponent