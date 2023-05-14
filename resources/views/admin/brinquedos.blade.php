@component('componente_header')
@endcomponent
<div class="content-page">
    <div class="container-fluid">

        

        <div class="container-fluid d-flex d-flex justify-content-between">

        <div class="header-title">
            <h4 class="card-title">Briquedos</h4>
        </div>
        <a href="#" type="button" data-toggle="modal" data-target="#add"><i
                        class="fa-solid fa-circle-plus fa-2xl"></i> </a>

            </div>

            <div class="container">
    @include('flash::message')

   
</div>

        <div class="header-action">
            <div class="header-action mr-5">
                


                <div class="modal fade" id="add" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Registar Brinquedos</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="">
                                <form method="POST" action="{{ asset('register_brinquedos') }}">
                                    @csrf
                                    <div class="row">

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">Nome do Brinquedo</label>
                                                <input id="name" type="text"
                                                    class="form-control @error('nome_bringuedo') is-invalid @enderror" name="nome_bringuedo"
                                                    value="{{ old('nome_bringuedo') }}" required autocomplete="nome_bringuedo" autofocus
                                                    placeholder="Informe o Nome do brinquedo">

                                                @error('nome_bringuedo')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">Quantidade do Brinquedo</label>
                                                <input id="name" type="number"
                                                    class="form-control @error('quantidade') is-invalid @enderror" name="quantidade"
                                                    value="{{ old('quantidade') }}" required autocomplete="quantidade" autofocus
                                                    placeholder="Informe a Quantidade do brinquedo">

                                                @error('quantidade')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        

                                       
                                  

                                    <button type="submit" class="btn btn-primary btn-block mt-2">
                                        Registar
                                    </button>
                                    <a href="{{route('brinquedos')}}" class="btn btn-danger btn-block mt-2">
                                        Voltar
                                    </a>
                                    <div class="col-lg-12 mt-3">

                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-xl-12 col-md-12 mb-4">
    <div class="card  shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">

                <div class="card-body">
        <div class="collapse" id="table-1">
            <div class="card"><kbd class="bg-dark">
                    <pre id="tables" class="text-white"></pre>
                </kbd></div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nª</th>
                    <th scope="col">Nome do Brinquedo</th>
                    <th scope="col">Quantidade</th>
                    
                    <th scope="col">Editar</th>

                </tr>
            </thead>
      
            @if(isset($item))
            @foreach($item as $it)
            <tbody>
                <tr>

                    <td>{{$it->id}}</td>
                  
                    <td>{{$it->nome_item}}</td>
                    <td>{{$it->quantidade}}</td>
                    
                    <td><a href="" data-toggle="modal" data-target="#edit{{$it->id}}"><i
                                class="fa-solid fa-pen-to-square fa-2xl"></i></a></td>

                </tr>

            </tbody>
           






            <div class="modal fade" id="edit{{$it->id}}" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Editar Brinquedos </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="{{ asset('editar_brinquedo') }}/{{$it->id}}">
                                @csrf
                                <div class="row">

                                <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">Nome do Brinquedo</label>
                                                <input id="name" type="text"
                                                    class="form-control @error('nome_bringuedo') is-invalid @enderror" required name="nome_bringuedo"
                                                    value="{{$it->nome_item}}" >

                                                @error('nome_bringuedo')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">Quantidade do Brinquedo</label>
                                                <input id="name" type="number"
                                                    class="form-control @error('quantidade') is-invalid @enderror" name="quantidade"
                                                    value="{{$it->quantidade}}" required autocomplete="quantidade" autofocus
                                                    placeholder="Informe a Quantidade do brinquedo">

                                                @error('quantidade')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                             

                                <button type="submit" class="btn btn-primary btn-block mt-2">
                                    Salvar Configurações
                                </button>
                                <a href="{{route('brinquedos')}}" class="btn btn-danger btn-block mt-2">
                                    Voltar
                                </a>
                                <div class="col-lg-12 mt-3">

                                </div>
                            </form>
                        </div>
                      
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </table>
    </div>
                </div>
            </div>

        </div>
    </div>
</div>


</div>






<div class="modal fade" id="ver" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detalhes de Eventos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">





                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Data de Entrega</th>
                            <th scope="col">Hora de Entrega</th>
                            <th scope="col">Data de Devolução</th>
                            <th scope="col">Hora de Devolução</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>22-03-2023</td>
                            <td>11:20</td>
                            <td>23-03-2023</td>
                            <td>11:20</td>
                        </tr>

                        <tr>
                            <td>22-03-2023</td>
                            <td>11:20</td>
                            <td>23-03-2023</td>
                            <td>11:20</td>
                        </tr>

                        <tr>
                            <td>22-03-2023</td>
                            <td>11:20</td>
                            <td>23-03-2023</td>
                            <td>21:20</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Sair</button>

            </div>
        </div>
    </div>
</div>


@component('componente_footer')
@endcomponent