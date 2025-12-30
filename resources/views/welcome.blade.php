@component('componente_header')
@endcomponent


        <!-- ================= DASHBOARD ================= -->
        <main class="flex-1 p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Eventos -->
                <a href="{{ route('Eventos') }}"
                   class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 flex justify-between items-center border-l-8 border-indigo-500">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Eventos</h3>
                        <p class="text-sm text-gray-500">Gestão de eventos</p>
                    </div>
                    <i class="fa-solid fa-calendar-days text-3xl text-indigo-500"></i>
                </a>

                <!-- Clientes -->
                <a href="{{ route('cliente') }}"
                   class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 flex justify-between items-center border-l-8 border-pink-500">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Clientes</h3>
                        <p class="text-sm text-gray-500">Lista de clientes</p>
                    </div>
                    <i class="fa-solid fa-users text-3xl text-pink-500"></i>
                </a>

              
                <!-- Pacotes -->
                <a href="{{ route('pacote') }}"
                   class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 flex justify-between items-center border-l-8 border-amber-500">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Pacotes</h3>
                        <p class="text-sm text-gray-500">Serviços combinados</p>
                    </div>
                    <i class="fa-solid fa-box text-3xl text-amber-500"></i>
                </a>

                <!-- Brinquedos -->
                <a href="{{ route('brinquedos') }}"
                   class="bg-white rounded-2xl shadow hover:shadow-xl transition p-6 flex justify-between items-center border-l-8 border-green-500">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Brinquedos</h3>
                        <p class="text-sm text-gray-500">Inventário</p>
                    </div>
                    <i class="fa-solid fa-horse text-3xl text-green-500"></i>
                </a>
              

            </div>

        </main>

       
@component('componente_footer')
@endcomponent
