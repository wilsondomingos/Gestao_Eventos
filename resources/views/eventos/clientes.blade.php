@component('componente_header')
@endcomponent

<div x-data="{
        openAdd: false,
        openViewId: null,
        openEditId: null
    }" class="min-h-screen flex flex-col bg-gray-100 px-4 sm:px-6 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Clientes</h1>
        <button @click="openAdd = true"
            class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
            <i class="fa-solid fa-circle-plus"></i> Novo Cliente
        </button>
    </div>

    {{-- FLASH --}}
    @include('flash::message')

    {{-- MODAL ADD CLIENTE --}}
    <div x-show="openAdd" x-cloak
        class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-3xl rounded-xl shadow-lg p-6 overflow-y-auto max-h-[90vh]">
            <h2 class="text-lg font-semibold mb-4">Registar Cliente</h2>
            <form method="POST" action="{{ route('register_cliente') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">* Nome</label>
                        <input type="text" name="name" required
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe o Nome do Cliente">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe o Email do Cliente">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefone</label>
                        <input type="text" name="Telefone"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe o Telefone do Cliente">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">BI / Passaporte</label>
                        <input type="text" name="bi"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe a Identidade do Cliente">
                    </div>
                   
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Profissão</label>
                        <input type="text" name="profissao"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe a profissão do cliente">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nacionalidade</label>
                        <select name="nacionalidade"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="">Nacionalidade</option>
                            <option value="Angolano">Angolano</option>
                            <option value="Portugues">Portugal</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nº Casa</label>
                        <input type="text" name="Casa"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe o Nº da Casa do Cliente">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Rua</label>
                        <input type="text" name="rua"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe a Rua do Cliente">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Bairro</label>
                        <input type="text" name="Bairro"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe o Bairro do Cliente">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cidade</label>
                        <input type="text" name="Cidade"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe a Cidade do Cliente">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Provincia</label>
                        <select name="provincia_id"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="">Provincia</option>
                            @if(isset($provincia))
                            @foreach($provincia as $prov)
                            <option value="{{$prov->id}}">{{$prov->provincia}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="openAdd = false"
                        class="px-4 py-2 bg-gray-300 rounded-lg">Cancelar</button>
                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Registar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE CLIENTES --}}
    <div class="overflow-x-auto bg-white rounded-xl shadow mt-6">
        <table class="w-full text-left text-sm divide-y divide-gray-200">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="px-4 py-3">Nome Completo</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Telefone</th>
                    <th class="px-4 py-3">BI / Passaporte</th>
                    <th class="px-4 py-3">Nacionalidade</th>
                 
                    <th class="px-4 py-3">Profissão</th>
                    <th class="px-4 py-3">Ver</th>
                    <th class="px-4 py-3">Editar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @if(isset($Cliente))
                @foreach($Cliente as $Cli)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2">{{$Cli->nome_cliente}}</td>
                    <td class="px-4 py-2">{{$Cli->email_cliente}}</td>
                    <td class="px-4 py-2">{{$Cli->telefone_cliente}}</td>
                    <td class="px-4 py-2">{{$Cli->bi_cliente}}</td>
                    <td class="px-4 py-2">{{$Cli->nacionalidade_cliente}}</td>
          
                    <td class="px-4 py-2">{{$Cli->Profissao_cliente}}</td>
                    <td class="px-4 py-2">
                        <button @click="openViewId = {{$Cli->cliente_id}}"
                            class="text-indigo-600 hover:text-indigo-800"><i
                                class="fa-solid fa-eye"></i></button>
                    </td>
                    <td class="px-4 py-2">
                        <button @click="openEditId = {{$Cli->cliente_id}}"
                            class="text-indigo-600 hover:text-indigo-800"><i
                                class="fa-solid fa-pen-to-square"></i></button>
                    </td>
                </tr>

                {{-- MODAL VIEW CLIENTE --}}
                <div x-show="openViewId === {{$Cli->cliente_id}}" x-cloak
                    class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white w-full max-w-2xl rounded-xl shadow-lg p-6 max-h-[90vh] overflow-y-auto">
                        <h2 class="text-lg font-semibold mb-4">Detalhes do Cliente</h2>
                        <div class="space-y-2">
                            <p>Nome: {{$Cli->nome_cliente}}</p>
                            <p>Email: {{$Cli->email_cliente}}</p>
                            <p>Telefone: {{$Cli->telefone_cliente}}</p>
                            <p>BI: {{$Cli->bi_cliente}}</p>
                            <p>Rua: {{$Cli->rua_cliente}}</p>
                            <p>Bairro: {{$Cli->bairro_cliente}}</p>
                            <p>Cidade: {{$Cli->cidade_cliente}}</p>
                            <p>Provincia: {{$Cli->provincia}}</p>
                        </div>
                        <div class="flex justify-end mt-4">
                            <button @click="openViewId = null"
                                class="px-4 py-2 bg-gray-300 rounded-lg">Fechar</button>
                        </div>
                    </div>
                </div>

                {{-- MODAL EDIT CLIENTE --}}
                <div x-show="openEditId === {{$Cli->cliente_id}}" x-cloak
                    class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
                    <div class="bg-white w-full max-w-3xl rounded-xl shadow-lg p-6 max-h-[90vh] overflow-y-auto">
                        <h2 class="text-lg font-semibold mb-4">Editar Cliente</h2>
                        <form method="POST" action="{{ asset('editar_cliente') }}/{{$Cli->cliente_id}}" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <input type="text" name="name" value="{{$Cli->nome_cliente}}" class="w-full border rounded-lg px-3 py-2">
                                <input type="email" name="email" value="{{$Cli->email_cliente}}" class="w-full border rounded-lg px-3 py-2">
                                <input type="text" name="Telefone" value="{{$Cli->telefone_cliente}}" class="w-full border rounded-lg px-3 py-2">
                                <input type="text" name="bi" value="{{$Cli->bi_cliente}}" class="w-full border rounded-lg px-3 py-2">
                                <input type="text" name="profissao" value="{{$Cli->Profissao_cliente}}" class="w-full border rounded-lg px-3 py-2">
                                <input type="text" name="rua" value="{{$Cli->rua_cliente}}" class="w-full border rounded-lg px-3 py-2">
                                <input type="text" name="Bairro" value="{{$Cli->bairro_cliente}}" class="w-full border rounded-lg px-3 py-2">
                                <input type="text" name="Cidade" value="{{$Cli->cidade_cliente}}" class="w-full border rounded-lg px-3 py-2">
                             <input type="text" name="Casa" value="{{$Cli->casa_cliente}}"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            placeholder="Informe o Nº da Casa do Cliente">

                                <select name="nacionalidade" class="w-full border rounded-lg px-3 py-2">
                                    <option value="{{$Cli->nacionalidade_cliente}}">{{$Cli->nacionalidade_cliente}}</option>
                                    <option value="Angolano">Angolano</option>
                                    <option value="Portugues">Portugal</option>
                                </select>
                                <select name="provincia_id" class="w-full border rounded-lg px-3 py-2">
                                    <option value="{{$Cli->provincia_id}}">{{$Cli->provincia}}</option>
                                    @foreach($provincia as $prov)
                                    <option value="{{$prov->id}}">{{$prov->provincia}}</option>
                                    @endforeach
                                </select>
                            </div>

                            
                            <div class="flex justify-end gap-2 mt-4">
                                <button type="button" @click="openEditId = null"
                                    class="px-4 py-2 bg-gray-300 rounded-lg">Cancelar</button>
                                <button type="submit"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Salvar</button>
                            </div>
                        </form>
                    </div>
                </div>

                @endforeach
                @endif
            </tbody>
        </table>
    </div>

    {{-- PAGINAÇÃO --}}
    <div class="mt-4">
        {{$Cliente->links()}}
    </div>
</div>

@component('componente_footer')
@endcomponent
