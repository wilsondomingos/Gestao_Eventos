@component('componente_header')
@endcomponent
<div class="content-page">
    <div class="container-fluid d-flex d-flex justify-content-between">

        <div class="header-title">
            <h4 class="card-title">Pacotes de Brinquedos</h4>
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
                                <h5 class="modal-title" id="exampleModalLabel">Registar Pacote de Brinquedos</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="">
                                <form method="POST" action="{{ asset('register_Pacotes_brinquedos') }}">
                                    @csrf
                                    <div class="row">

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">Nome do Pacotes de Brinquedo</label>
                                                <input id="name" type="text"
                                                    class="form-control @error('nome_pacote_bringuedo') is-invalid @enderror"
                                                    name="nome_pacote_bringuedo"
                                                    value="{{ old('nome_pacote_bringuedo') }}" required
                                                    autocomplete="nome_pacote_bringuedo" autofocus
                                                    placeholder="Informe o Nome do Pacote brinquedo">

                                                @error('nome_pacote_bringuedo')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">Preço do Pacotes de Brinquedo</label>
                                                <input id="name" type="number"
                                                    class="form-control @error('preco_pacote_bringuedo') is-invalid @enderror"
                                                    name="preco_pacote_bringuedo"
                                                    value="{{ old('preco_pacote_bringuedo') }}" required
                                                    autocomplete="preco_pacote_bringuedo" autofocus
                                                    placeholder="Informe o Preço do Pacote brinquedo">

                                                @error('preco_pacote_bringuedo')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="form-group ml-5">
                                            <label for="Brinquedos">Brinquedos</label>
                                            @foreach($item as $it)
                                            <br>
                                            <input class="form-check-input  @error('Brinquedos')is-invalid @enderror"
                                                name="Brinquedos[]" type="checkbox" value="{{$it->id}}">
                                                {{$it->quantidade}}  {{$it->nome_item}}  
                                                @endforeach
                                            @error('Brinquedos')
                                            <div class="invalid-feedback">
                                                {{$message}}
                                            </div>
                                            @enderror
                                        </div>



                                        <button type="submit" class="btn btn-primary btn-block mt-2">
                                            Registar
                                        </button>
                                        <a href="#" class="btn btn-danger btn-block mt-2">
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
                    <th scope="col">Nome do Pacote de Brinquedo</th>
                    <th scope="col">Preço do Pacote de Brinquedo</th>
                    <th scope="col">Ver</th>
                    <th scope="col">Editar</th>

                </tr>
            </thead>

            @if(isset($Pacotes))
            @foreach($Pacotes as $Pacote)
            <tbody>
                <tr>

                    <td>{{$Pacote->id}}</td>

                    <td>{{$Pacote->nome_pacote}}</td>
                    <td>{{number_format($Pacote->preco_pacote,2,",",".")}} KZ</td>

                    <td><a href="" data-toggle="modal" data-target="#ver{{$Pacote->id}}">
                        <i class="fa-solid fa-eye fa-2xl"></i></a></td>
                    <td><a href="" data-toggle="modal" data-target="#edit{{$Pacote->id}}"><i
                                class="fa-solid fa-pen-to-square fa-2xl"></i></a></td>

                </tr>

            </tbody>


            <div class="modal fade" id="ver{{$Pacote->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Itens do Pacote</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                        @foreach($item as $it)
                            @foreach($Pacote_item as $pacote_item)
                                @if($Pacote->id == $pacote_item->pacote_id && $it->id ==$pacote_item->item_id)
                                <p>{{$it->quantidade}}  {{$it->nome_item}}</p>
                                @endif
                            @endforeach
                        @endforeach
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Sair</button>
            
                        </div>
                    </div>
                </div>
            </div>
          






            <div class="modal fade" id="edit{{$Pacote->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Editar Brinquedos </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="{{ asset('editar_Pacotes_brinquedos') }}/{{$Pacote->id}}">
                                @csrf
                                <div class="row">

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Nome do Pacotes de Brinquedo</label>
                                            <input id="name" type="text"
                                                class="form-control @error('nome_pacote_bringuedo') is-invalid @enderror"
                                                name="nome_pacote_bringuedo" value="{{$Pacote->nome_pacote}}"
                                                required autocomplete="nome_pacote_bringuedo" autofocus
                                                placeholder="Informe o Nome do Pacote brinquedo">

                                            @error('nome_pacote_bringuedo')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>




                                    <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">Preço do Pacotes de Brinquedo</label>
                                                <input id="name" type="number"
                                                    class="form-control @error('preco_pacote_bringuedo') is-invalid @enderror"
                                                    name="preco_pacote_bringuedo"
                                                    value="{{$Pacote->preco_pacote}}" required
                                                    autocomplete="preco_pacote_bringuedo" autofocus
                                                    placeholder="Informe o Preço do Pacote brinquedo">

                                                @error('preco_pacote_bringuedo')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group ml-5">
                                            <label for="Brinquedos">Brinquedos</label>
                                            @foreach($item as $it)
                                            <br>
                                            <input class="form-check-input  @error('Brinquedos')is-invalid @enderror"
                                                name="Brinquedos[]" type="checkbox" value="{{$it->id}}"   @if($Pacote->item->contains($it)) checked @endif id="defaultCheck1" >
                                                {{$it->quantidade}}   {{$it->nome_item}}  
                                                @endforeach
                                            @error('Brinquedos')
                                            <div class="invalid-feedback">
                                                {{$message}}
                                            </div>
                                            @enderror
                                        </div>

                                    <button type="submit" class="btn btn-primary btn-block mt-2">
                                        Registar
                                    </button>
                                    <a href="#" class="btn btn-danger btn-block mt-2">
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









@component('componente_footer')
@endcomponent