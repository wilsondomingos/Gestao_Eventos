@component('componente_header') 
@endcomponent

<div class="container mx-auto p-4 space-y-6" x-data="{ openChangePassword: false }">

    <!-- Flash messages -->
    <div>
        @include('flash::message')
    </div>

    <!-- Perfil do Usuário -->
    <div class="bg-white shadow rounded-lg p-6 space-y-4">
        @if(isset($user))
            @foreach($user as $usr)
                <div class="space-y-2">
                    <p class="font-semibold text-gray-700">Nome: <span class="font-normal">{{$usr->name}}</span></p>
                    <p class="font-semibold text-gray-700">Email: <span class="font-normal">{{$usr->email}}</span></p>
                    <p class="font-semibold text-gray-700">Nível de Acesso: <span class="font-normal">{{$usr->nome_acesso}}</span></p>
                </div>
                <button @click="openChangePassword = true" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Alterar Senha
                </button>
            @endforeach
        @endif
    </div>

    <!-- Modal Alterar Senha -->
    <div x-show="openChangePassword" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50" x-cloak>
        <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6 relative">
            <h2 class="text-xl font-bold mb-4">Alterar Senha</h2>
            <button @click="openChangePassword = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">&times;</button>

            <form action="{{ asset('editar_perfil') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Senha Antiga</label>
                    <input type="password" name="senhaAntiga" placeholder="Insere a senha antiga" 
                           class="w-full border rounded px-3 py-2 @error('senhaAntiga') border-red-500 @enderror">
                    @error('senhaAntiga')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Senha Nova</label>
                    <input type="password" name="senhanova" placeholder="Insere a senha nova"
                           class="w-full border rounded px-3 py-2 @error('senhanova') border-red-500 @enderror">
                    @error('senhanova')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Confirmar Senha Nova</label>
                    <input type="password" name="confirmarSenha" placeholder="Confirmar a senha nova"
                           class="w-full border rounded px-3 py-2 @error('confirmarSenha') border-red-500 @enderror">
                    @error('confirmarSenha')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Salvar</button>
                    <button type="button" @click="openChangePassword = false" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Fechar</button>
                </div>
            </form>
        </div>
    </div>

</div>



<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
