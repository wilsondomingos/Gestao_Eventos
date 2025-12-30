@component('componente_header') 
@endcomponent

<div class="container mx-auto p-4 space-y-6" x-data="{ openAdd: false }">

    <!-- Page Heading -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
        <button @click="openAdd = true" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center gap-2">
            <i class="fas fa-download"></i> Generate Report
        </button>
    </div>

    <!-- Cards Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

        <!-- Total Valor Mensal -->
        <div class="bg-white shadow rounded-lg p-4 flex justify-between items-center border-l-4 border-blue-600">
            <div>
                <p class="text-xs font-semibold text-blue-600 uppercase">Total Valor Mensal</p>
                <p class="text-xl font-bold text-gray-800">$40,000</p>
            </div>
            <i class="fas fa-calendar fa-2x text-gray-300"></i>
        </div>

        <!-- Total Valor Anual -->
        <div class="bg-white shadow rounded-lg p-4 flex justify-between items-center border-l-4 border-green-600">
            <div>
                <p class="text-xs font-semibold text-green-600 uppercase">Total Valor Anual</p>
                <p class="text-xl font-bold text-gray-800">$215,000</p>
            </div>
            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
        </div>

        <!-- Eventos -->
        <div class="bg-white shadow rounded-lg p-4 flex justify-between items-center border-l-4 border-teal-600">
            <div>
                <p class="text-xs font-semibold text-teal-600 uppercase">Eventos</p>
                <p class="text-xl font-bold text-gray-800">50</p>
                <div class="w-full bg-gray-200 h-2 rounded mt-1">
                    <div class="bg-teal-600 h-2 rounded" style="width: 50%;"></div>
                </div>
            </div>
            <i class="fa-sharp fa-solid fa-calendar-days fa-2x text-gray-300"></i>
        </div>

        <!-- Clientes -->
        <div class="bg-white shadow rounded-lg p-4 flex justify-between items-center border-l-4 border-yellow-500">
            <div>
                <p class="text-xs font-semibold text-yellow-500 uppercase">Clientes</p>
                <p class="text-xl font-bold text-gray-800">18</p>
            </div>
            <i class="fa-sharp fa-solid fa-users fa-2x text-gray-300"></i>
        </div>

    </div>

    <!-- Formulário de Pesquisa -->
    <div class="bg-white shadow rounded-lg p-6">
        <form class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Eventos</label>
                    <select class="w-full border rounded px-3 py-2">
                        <option selected>Escolher...</option>
                        <option>Evento 1</option>
                        <option>Evento 2</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Clientes</label>
                    <select class="w-full border rounded px-3 py-2">
                        <option selected>Escolher...</option>
                        <option>Cliente 1</option>
                        <option>Cliente 2</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Pacotes</label>
                    <select class="w-full border rounded px-3 py-2">
                        <option selected>Escolher...</option>
                        <option>Pacote 1</option>
                        <option>Pacote 2</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1 font-semibold text-gray-700">Data</label>
                    <input type="date" class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Pesquisar</button>
        </form>
    </div>

    <!-- Modal Adicionar -->
    <div x-show="openAdd" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50" x-cloak>
        <div class="bg-white w-full max-w-3xl rounded-lg shadow-lg p-6 relative overflow-y-auto max-h-[90vh]">
            <h2 class="text-xl font-bold mb-4">Adicionar Novo</h2>
            <button @click="openAdd = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">&times;</button>
            <form class="space-y-4">
                <input type="text" placeholder="Nome" class="w-full border rounded px-3 py-2">
                <input type="email" placeholder="Email" class="w-full border rounded px-3 py-2">
                <input type="password" placeholder="Senha" class="w-full border rounded px-3 py-2">
                <div class="flex justify-end gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Salvar</button>
                    <button @click="openAdd = false" type="button" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Fechar</button>
                </div>
            </form>
        </div>
    </div>



<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
