@component('componente_header')
 @endcomponent
 

                <!-- Begin Page Content -->
                <div class="container-fluid">

                

                  
                    <div class="row">

                        <!-- Content Column -->
                        <div class="col-lg-12 mb-4" >

                         

                            <!-- Color System -->
                            <div class="row">
                               
                                <div class="col-xl-6 col-md-6 mb-4">
                                    <a href="{{route('Eventos')}}">
                                    <div class="card border-left-dark shadow h-100  py-2" >
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                   
                                                   
                                              
                                                    <div class="text-xs font-weight-bold text-dark text-uppercase mb-1" >
                                                        Eventos</div>
                                                    
                                                </div>
                                                <i class="fa-sharp fa-solid fa-calendar-days fa-2xl"></i>
                                                <!-- Counter - Alerts -->
                                                <span class="badge badge-danger badge-counter">3+</span>
                                                <div class="col-auto">
                                                    
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                </div>
                           

                                <div class="col-xl-6 col-md-6 mb-4">
                                    <a href="{{route('cliente')}}">
                                    <div class="card border-left-dark shadow h-100 py-2" >
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                                        
                                                        Clientes</div>
                                                   
                                                </div>
                                                <i class="fa-sharp fa-solid fa-users fa-2xl"></i>
                                                <!-- Counter - Alerts -->
                                                <span class="badge badge-danger badge-counter">3+</span>
                                                <div class="col-auto">
                                                 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                </div>
                                @if(Auth::user()->acesso_id == 1)
                                <div class="col-xl-6 col-md-6 mb-4">
                                    <a href="{{route('pacote')}}">
                                    <div class="card border-left-dark shadow h-100 py-2" >
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                                        Pacotes</div>
                                                   
                                                </div>
                                                <i class="fa-solid fa-box fa-2xl"></i>
                                                <div class="col-auto">
                                               
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                </div>
                                @endif
                                @if(Auth::user()->acesso_id == 1)
                                <div class="col-xl-6 col-md-6 mb-4">
                                    <a href="{{route('brinquedos')}}">
                                    <div class="card border-left-dark shadow h-100 py-2" >
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                                        Brinquedos</div>
                                                    
                                                </div>
                                                <div class="col-auto">
                                                <i class="fa-solid fa-horse fa-2xl"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                </div>
                                @endif
                            </div>
                            

                        </div>

                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

           
@component('componente_footer')
 @endcomponent