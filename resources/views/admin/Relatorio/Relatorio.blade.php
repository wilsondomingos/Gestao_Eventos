@component('componente_header') 
@endcomponent

<div class="container mx-auto p-4 space-y-6" x-data="{ openAdd: false }">

    <!-- Page Heading -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
     
    </div>

  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

    <!-- Total Valor Mensal -->
    <div class="bg-white shadow rounded-lg p-4 flex justify-between items-center border-l-4 border-blue-600">
        <div>
            <p class="text-xs font-semibold text-blue-600 uppercase">Total Valor Mensal</p>
            <p class="text-xl font-bold text-gray-800">{{ number_format($totalValorMensal, 2, ',', '.') }} KZ</p>
        </div>
        <i class="fas fa-calendar fa-2x text-gray-300"></i>
    </div>

    <!-- Total Valor Anual -->
    <div class="bg-white shadow rounded-lg p-4 flex justify-between items-center border-l-4 border-green-600">
        <div>
            <p class="text-xs font-semibold text-green-600 uppercase">Total Valor Anual</p>
            <p class="text-xl font-bold text-gray-800">{{ number_format($totalValorAnual, 2, ',', '.') }} KZ</p>
        </div>
        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
    </div>

    <!-- Eventos -->
    <div class="bg-white shadow rounded-lg p-4 flex justify-between items-center border-l-4 border-teal-600">
        <div>
            <p class="text-xs font-semibold text-teal-600 uppercase">Eventos</p>
            <p class="text-xl font-bold text-gray-800">{{ $totalEventos }}</p>
            <div class="w-full bg-gray-200 h-2 rounded mt-1">
                <div class="bg-teal-600 h-2 rounded" style="width: {{ min($totalEventos,100) }}%;"></div>
            </div>
        </div>
        <i class="fa-sharp fa-solid fa-calendar-days fa-2x text-gray-300"></i>
    </div>

    <!-- Clientes -->
    <div class="bg-white shadow rounded-lg p-4 flex justify-between items-center border-l-4 border-yellow-500">
        <div>
            <p class="text-xs font-semibold text-yellow-500 uppercase">Clientes</p>
            <p class="text-xl font-bold text-gray-800">{{ $totalClientes }}</p>
        </div>
        <i class="fa-sharp fa-solid fa-users fa-2x text-gray-300"></i>
    </div>

</div>


    <!-- Formulário de Pesquisa -->
    <div class="bg-white shadow rounded-lg p-6">
    <form method="GET" action="{{ route('relatorio.filtrar') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Eventos</label>
                <select name="evento_id" class="w-full border rounded px-3 py-2">
                    <option value="">Escolher...</option>
                    @foreach($eventos as $evento)
                        <option value="{{ $evento->id }}" {{ request('evento_id') == $evento->id ? 'selected' : '' }}>
                            {{ $evento->tipo_evento }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Clientes</label>
                <select name="cliente_id" class="w-full border rounded px-3 py-2">
                    <option value="">Escolher...</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->nome_cliente }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Pacotes</label>
                <select name="pacote_id" class="w-full border rounded px-3 py-2">
                    <option value="">Escolher...</option>
                    @foreach($pacotes as $pacote)
                        <option value="{{ $pacote->id }}" {{ request('pacote_id') == $pacote->id ? 'selected' : '' }}>
                            {{ $pacote->nome_pacote }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Data</label>
                <input type="date" name="data" value="{{ request('data') }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Pesquisar</button>
    </form>
</div>




<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
