@component('componente_header') 
@endcomponent

<!-- Alpine.js para modais -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div class="p-4">

  <div x-data="{ openAdd: false }">
    <!-- Cabeçalho -->
    <div class="flex justify-between items-center mb-4">
        <h4 class="text-2xl font-semibold">Utilizadores</h4>
        <button @click="openAdd = true" class="text-blue-600 hover:text-blue-800">
            <i class="fa-solid fa-circle-plus fa-2xl"></i>
        </button>
    </div>

    <!-- Flash messages -->
    <div class="mb-4">
        @include('flash::message')
    </div>

    <!-- Modal Adicionar Utilizador -->
      <!-- Modal -->
    <div x-show="openAdd" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50" x-cloak>
        <div class="bg-white w-full max-w-3xl rounded-lg shadow-lg p-6 relative overflow-y-auto max-h-[90vh]">
            <h5 class="text-lg font-semibold mb-4">Adicionar Utilizador</h5>
                <button @click="openAdd = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">&times;</button>
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-gray-700">Nome</label>
                            <input type="text" name="name" value="{{ old('name') }}" required 
                                class="w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror"
                                placeholder="Informe o Nome do utilizador">
                            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required 
                                class="w-full border rounded px-3 py-2 @error('email') border-red-500 @enderror"
                                placeholder="Informe o Email do utilizador">
                            @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-gray-700">Senha</label>
                            <input type="password" name="password" required
                                class="w-full border rounded px-3 py-2 @error('password') border-red-500 @enderror"
                                placeholder="Informe a Senha do Utilizador">
                            @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-gray-700">Confirmar Senha</label>
                            <input type="password" name="password_confirmation" required
                                class="w-full border rounded px-3 py-2" placeholder="Confirmar a Senha">
                        </div>
                        <div class="col-span-2">
                            <label class="text-gray-700">Nivel de Acesso</label>
                            <select name="acesso_id" class="w-full border rounded px-3 py-2 @error('acesso_id') border-red-500 @enderror">
                                <option value="">Nivel de Acesso</option>
                                @foreach ($acesso as $aces)
                                    <option value="{{ $aces->id }}">{{ $aces->nome_acesso }}</option>
                                @endforeach
                            </select>
                            @error('acesso_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Registar</button>
                        <button @click="openAdd = false" type="button" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Fechar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabela de Utilizadores -->
    <div class="overflow-x-auto bg-white shadow rounded-lg p-4 mt-6">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Nome Completo</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Nivel de Acesso</th>
                    <th class="px-4 py-2">Editar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($user as $us)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2">{{$us->name}}</td>
                    <td class="px-4 py-2">{{$us->email}}</td>
                    <td class="px-4 py-2">
                        @foreach ($acesso as $aces)
                            @if($aces->id == $us->acesso_id)
                                {{$aces->nome_acesso}}
                            @endif
                        @endforeach
                    </td>
                    <td class="px-4 py-2" x-data="{ openEdit: false }">
                        <button @click="openEdit = true"><i class="fa-solid fa-pen-to-square"></i></button>
                        <div x-show="openEdit" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50" x-cloak>
                            <div class="bg-white w-full max-w-2xl rounded-lg shadow-lg p-6 relative overflow-y-auto max-h-[90vh]">
                                <h5 class="text-lg font-semibold mb-4">Editar Utilizador</h5>
                                <button @click="openEdit = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">&times;</button>
                                <form method="POST" action="{{ asset('editar_utilizador') }}/{{$us->id}}" class="space-y-4">
                                    @csrf
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="text-gray-700">Nome</label>
                                            <input type="text" name="name" value="{{$us->name}}" class="w-full border rounded px-3 py-2">
                                        </div>
                                        <div>
                                            <label class="text-gray-700">Email</label>
                                            <input type="email" name="email" value="{{$us->email}}" class="w-full border rounded px-3 py-2">
                                        </div>
                                        <div class="col-span-2">
                                            <label class="text-gray-700">Nivel de Acesso</label>
                                            <select name="acesso_id" class="w-full border rounded px-3 py-2">
                                                @foreach ($acesso as $aces)
                                                    <option value="{{ $aces->id }}" @if($aces->id == $us->acesso_id) selected @endif>{{ $aces->nome_acesso }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="flex justify-end gap-2 mt-4">
                                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Salvar</button>
                                        <button @click="openEdit = false" type="button" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Fechar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@component('componente_footer')
@endcomponent
