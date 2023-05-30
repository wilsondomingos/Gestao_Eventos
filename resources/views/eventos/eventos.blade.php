@component('componente_header')
@endcomponent
<div class="content-page">




    <div class="container-fluid d-flex d-flex justify-content-between">

        <div class="header-title">
            <h4 class="card-title">Eventos</h4>

        </div>
        <a href="#" type="button" data-toggle="modal" data-target="#add"><i class="fa-solid fa-circle-plus fa-2xl"></i>
        </a>


    </div>
    <div class="container">
        @include('flash::message')


    </div>

    <div class="header-action">
        <div class="header-action mr-5">



            <div class="modal fade" id="add" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="width: 70vw; position: relative; right: 10vw;">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Registar Eventos</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="">
                            <form method="POST" action="{{ route('register_eventos') }}">
                                @csrf
                                <div class="row">

                                    <div class="col-lg-12">
                                        <label class=" mb-0 text-white">Tipo de Evento</label>
                                        <div class="form-group">


                                            <select class="form-control  @error('tipo_id') is-invalid @enderror"
                                                name="tipo_id" id="">
                                                <option value="">Tipo de Evento</option>




                                                @if(isset($tipo))
                                                @foreach($tipo as $tp)
                                                <option value="{{$tp->id}}">{{$tp->tipo_evento}}</option>
                                                @endforeach
                                                @endif



                                            </select>
                                            @error('tipo_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="form-group col-6">
                                                <label class="text-secondary">Data da Marcação</label>
                                                <input id="data_marcacao" type="date"
                                                    class="form-control @error('data_marcacao') is-invalid @enderror"
                                                    name="data_marcacao" value="{{ old('data_marcacao') }}" required
                                                    autocomplete="data_marcacao">

                                                @error('data_marcacao')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-6">
                                                <label class="text-secondary">Data de Entrega</label>
                                                <input id="data_entrega" type="date"
                                                    class="form-control @error('data_entrega') is-invalid @enderror"
                                                    name="data_entrega" value="{{ old('data_entrega') }}" required
                                                    autocomplete="data_entrega">

                                                @error('data_entrega')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="form-group col-6">
                                                <label class="text-secondary">Hora da Marcação</label>
                                                <input id="hora_marcacao" type="time"
                                                    class="form-control @error('hora_marcacao') is-invalid @enderror"
                                                    name="hora_marcacao" value="{{ old('hora_marcacao') }}" required
                                                    autocomplete="hora_marcacao">

                                                @error('hora_marcacao')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-6">
                                                <label class="text-secondary">Hora de Entrega</label>
                                                <input id="hora_entrega" type="time"
                                                    class="form-control @error('hora_entrega') is-invalid @enderror"
                                                    name="hora_entrega" value="{{ old('hora_entrega') }}" required
                                                    autocomplete="hora_entrega">

                                                @error('hora_entrega')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="form-group col-6">
                                                <label class="text-secondary">Primeira Parcela</label>
                                                <input id="primeira_parcela" type="number"
                                                    class="form-control @error('primeira_parcela') is-invalid @enderror"
                                                    name="primeira_parcela" value="{{ old('primeira_parcela') }}"
                                                    required autocomplete="primeira_parcela">

                                                @error('primeira_parcela')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-6">
                                                <label class="text-secondary">Segunda Parcela</label>
                                                <input id="segunda_parcela" type="number"
                                                    class="form-control @error('segunda_parcela') is-invalid @enderror"
                                                    name="segunda_parcela" value="{{ old('segunda_parcela') }}"
                                                    autocomplete="segunda_parcela" readonly>

                                                @error('segunda_parcela')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <label class=" mb-0 text-white">Pacote</label>
                                        <div class="form-group">


                                            <select class="form-control  @error('Pacote') is-invalid @enderror"
                                                name="Pacote" id="">
                                                <option value="">Pacote</option>




                                                @if(isset($pacote))
                                                @foreach($pacote as $pacote)
                                                <option value="{{$pacote->id}}">{{$pacote->nome_pacote}}</option>
                                                @endforeach
                                                @endif



                                            </select>
                                            @error('Pacote')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class=" mb-0 text-white">Cliente</label>
                                        <div class="form-group">


                                            <select class="form-control  @error('Cliente') is-invalid @enderror"
                                                name="Cliente" id="">
                                                <option value="">Cliente</option>




                                                @if(isset($cliente))
                                                @foreach($cliente as $cliente)
                                                <option value="{{$cliente->id}}">{{$cliente->nome_cliente}} /
                                                    {{$cliente->bi_cliente}}</option>
                                                @endforeach
                                                @endif



                                            </select>
                                            @error('Cliente')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Nome do Contemplado</label>
                                            <input id="Contemplado" type="text"
                                                class="form-control @error('Contemplado') is-invalid @enderror"
                                                name="Contemplado" value="{{ old('Contemplado') }}" required
                                                autocomplete="bi" autofocus placeholder="Informe o nome do Contemplado">

                                            @error('Contemplado')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Quantidade de Crianças</label>
                                            <input id="qtdCrianca" type="number"
                                                class="form-control @error('qtdCrianca') is-invalid @enderror"
                                                name="qtdCrianca" value="{{ old('qtdCrianca') }}" required
                                                autocomplete="bi" autofocus
                                                placeholder="Informe a quantidade de criança">

                                            @error('qtdCrianca')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Tema do Evento</label>
                                            <input id="tema_evento" type="text"
                                                class="form-control @error('tema_evento') is-invalid @enderror"
                                                name="tema_evento" value="{{ old('tema_evento') }}" required
                                                autocomplete="bi" autofocus placeholder="Informe o tema do evento">

                                            @error('tema_evento')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Nº Casa</label>
                                            <input id="Casa" type="text"
                                                class="form-control @error('Casa') is-invalid @enderror" name="Casa"
                                                value="{{ old('Casa') }}" required autocomplete="Casa" autofocus
                                                placeholder="Informe o Nº da Casa do Cliente">

                                            @error('Casa')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Bairro</label>
                                            <input id="Bairro" type="text"
                                                class="form-control @error('Bairro') is-invalid @enderror" name="Bairro"
                                                value="{{ old('Bairro') }}" required autocomplete="bi" autofocus
                                                placeholder="Informe o Bairro do Cliente">

                                            @error('Bairro')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Cidade</label>
                                            <input id="Cidade" type="text"
                                                class="form-control @error('Cidade') is-invalid @enderror" name="Cidade"
                                                value="{{ old('Cidade') }}" required autocomplete="bi" autofocus
                                                placeholder="Informe a Cidade do Cliente">

                                            @error('Cidade')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="exampleFormControlTextarea1">Descrição</label>
                                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                                                name="descricao"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 mt-2">
                                        <div class="form-check form-check-inline">
                                            <div class="custom-control custom-checkbox custom-control-inline mb-3">
                                                <input type="checkbox" class="custom-control-input m-0"
                                                    id="inlineCheckbox1">

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block mt-2">
                                    Registar
                                </button>
                                <a href="" class="btn btn-danger btn-block mt-2">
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
                                    <th scope="col">Evento</th>
                                    <th scope="col">Data da Macação</th>
                                    <th scope="col">Hora da Marcação</th>
                                    <th scope="col">Data de Entrga</th>
                                    <th scope="col">Hora de entrga</th>
                                    <th scope="col">Estado</th>
                                    <th scope="col">Valor</th>
                                    <th scope="col">Ver</th>
                                    <th scope="col">Pdf</th>
                                    <th scope="col">Contrato</th>
                                    <th scope="col">Finalizar</th>

                                    
                    
                                </tr>
                            </thead>
                            @if(isset($eventos))
                            @foreach($eventos as $ev)
                            <tbody>
                                <tr>
                                    
                                 
                                    <td>{{$ev->tipo_evento}}</td>
                                  
                                    <td>
                                        <?php echo date("d-m-Y",strtotime($ev->data_aluguer)); ?>
                                    </td>
                                    <td>
                                        <?php echo date("H:i",strtotime($ev->hora_aluguer)); ?>
                                    </td>
                                    <td>
                                        <?php echo date("d-m-Y",strtotime($ev->data_entrega)); ?>
                                    </td>
                                    <td>
                                        <?php echo date("H:i",strtotime($ev->hora_entrega)); ?>
                                    </td>
                                    @if($ev->estado==1)
                                    <td>Primeira Pacela </td>
                                    @elseif($ev->estado==2)
                                    <td>Segunda Pacela</td>
                                    @endif
                                    <td>{{number_format($ev->primeira_parcela + $ev->segunda_parcela,2,",",".")}} KZ</td>
                                    <td><a href="" data-toggle="modal" data-target="#ver{{$ev->id_evento}}">
                                            <i class="fa-solid fa-eye fa-2xl"></i></a></td>
                    
                                    <td><a href="{{asset('/comprovativo')}}/{{$ev->id_evento}}" target="_blank">
                                            <i class="fa-sharp fa-solid fa-file-pdf fa-2xl"></i></a></td>
                    
                    
                                    <td><a href="{{asset('/contrato')}}/{{$ev->id_evento}}" target="_blank">
                                            <i class="fa-sharp fa-solid fa-file-word fa-2xl"></i></a>
                                          
                                        </td>

                                          
                                           
                                    @if(number_format($ev->primeira_parcela + $ev->segunda_parcela,2,",",".") < number_format($ev->preco_pacote,2,",","."))
                                    
                                    <td><a href="" data-toggle="modal" data-target="#edit{{$ev->id_evento}}"><i
                                                class="fa-solid fa-pen-to-square fa-2xl"></i></a>
                                             {{number_format($ev->primeira_parcela + $ev->segunda_parcela,2,",",".")}}
                                             {{number_format($ev->preco_pacote,2,",",".")}}
                                            </td>
                                    @else
                                    <td><i class="fa-sharp fa-solid fa-check fa-2xl" style="color: #6dec18;"></i></td>
                                    @endif
                                   
                                   
                                  
                                </tr>
                    
                            </tbody>
                    
                    
                            <div class="modal fade" id="ver{{$ev->id_evento}}" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="width: 70vw; position: relative; right: 10vw;">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Detalhes de Eventos </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                        
                                           
                    
                                            <p>Tema do Evento: {{$ev->tema_evento}}</p>
                                            <p>Contemplado: {{$ev->nome_contemplado}}</p>
                                            <p>Quantidade de Criança: {{$ev->quantidade_de_crianca}}</p>
                    
                    
                                            <hr>
                                            <p>Pacote: {{$ev->nome_pacote}}</p>
                                            <p>Pacote: {{number_format($ev->preco_pacote,2,",",".")}}</p>
                                            <p>Cliente: {{$ev->nome_cliente}}</p>
                    
                                            <p>Casa: {{$ev->casa_evento}}</p>
                                            <p>Bairro: {{$ev->bairro_evento}}</p>
                                            <p>Cidade: {{$ev->cidade_evento}}</p>
                    
                                            <hr>
                                            Descrição:
                    
                                            <p style="text-align: justify;">{{$ev->descricao}}</p>
                    
                                            <hr>
                                            <p>Utilizador: {{$ev->name}}</p>
                                          
                    
                                        </div>
                    
                                    </div>
                                </div>
                            </div>
                    
                    
                    
                    
                            <div class="modal fade" id="edit{{$ev->id_evento}}" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="width: 70vw; position: relative; right: 10vw;">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Finalizar Evento </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="{{ asset('finalizar_eventos') }}/{{$ev->id}}">
                                                @csrf
                                                <div class="col-lg-12">
                                                    <div class="row">
                                                        <div class="form-group col-6">
                                                            <label class="text-secondary">Primeira Parcela</label>
                                                            <input id="primeira_parcela" type="number"
                                                                class="form-control @error('primeira_parcela') is-invalid @enderror"
                                                                name="primeira_parcela" value="{{$ev->primeira_parcela}}" required
                                                                autocomplete="primeira_parcela" readonly>
                    
                                                            @error('primeira_parcela')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                            @enderror
                                                        </div>
                                                        <div class="form-group col-6">
                                                            <label class="text-secondary">Segunda Parcela</label>
                                                            <input id="segunda_parcela" type="number"
                                                                class="form-control @error('segunda_parcela') is-invalid @enderror"
                                                                name="segunda_parcela" value="{{ old('segunda_parcela') }}"
                                                                autocomplete="segunda_parcela">
                    
                                                            @error('segunda_parcela')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                    
                    
                                                <button type="submit" class="btn btn-primary btn-block mt-2">
                                                    Finalizar
                                                </button>
                                                <a href="" class="btn btn-danger btn-block mt-2">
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
                        <div class="container">
                            {{$eventos->links()}}
                        </div>
                    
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
                            <th scope="col">Utilizador</th>
                            <th scope="col">Pacote</th>
                            <th scope="col">Cliente</th>
                            <th scope="col">Casa</th>
                            <th scope="col">Bairro</th>
                            <th scope="col">Cidade</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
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