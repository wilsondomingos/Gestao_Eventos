@component('componente_header')
@endcomponent
<div class="content-page">




    <div class="container-fluid d-flex d-flex justify-content-between">

        <div class="header-title">
            <h4 class="card-title">Clientes</h4>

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
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Registar Clientes</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="">
                            <form method="POST" action="{{ route('register_cliente') }}">
                                @csrf
                                <div class="row">

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Nome</label>
                                            <input id="name" type="text"
                                                class="form-control @error('name') is-invalid @enderror" name="name"
                                                value="{{ old('name') }}" required autocomplete="name" autofocus
                                                placeholder="Informe o Nome do Cliente">

                                            @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Email</label>
                                            <input id="email" type="email"
                                                class="form-control @error('email') is-invalid @enderror" name="email"
                                                value="{{ old('email') }}" required autocomplete="email"
                                                placeholder="Informe o Email do Cliente">

                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Telefone</label>
                                            <input id="name" type="text"
                                                class="form-control @error('Telefone') is-invalid @enderror"
                                                name="Telefone" value="{{ old('Telefone') }}" required
                                                autocomplete="name" autofocus
                                                placeholder="Informe o Telefone do Cliente">

                                            @error('Telefone')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">BI / Passaporte</label>
                                            <input id="name" type="text"
                                                class="form-control @error('bi') is-invalid @enderror" name="bi"
                                                value="{{ old('bi') }}" required autocomplete="bi" autofocus
                                                placeholder="Informe a Identidade do Cliente">

                                            @error('bi')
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
                                <a href="{{route('cliente')}}" class="btn btn-danger btn-block mt-2">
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
<div class="card-body">
    <div class="collapse" id="table-1">
        <div class="card"><kbd class="bg-dark">
                <pre id="tables" class="text-white"></pre>
            </kbd></div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">Nome Completo</th>
                <th scope="col">Email</th>
                <th scope="col">Telefone</th>
                <th scope="col">BI / Passaporte</th>
                <th scope="col">Casa</th>
                <th scope="col">Bairro</th>
                <th scope="col">Cidade</th>

                <th scope="col">Editar</th>

            </tr>
        </thead>
        @if(isset($Cliente))
        @foreach($Cliente as $Cli)
        <tbody>
            <tr>

                <td>{{$Cli->nome_cliente}}</td>
                <td>{{$Cli->email_cliente}}</td>
                <td>{{$Cli->telefone_cliente}}</td>
                <td>{{$Cli->bi_cliente}}</td>
                <td>{{$Cli->casa_cliente}}</td>
                <td>{{$Cli->bairro_cliente}}</td>
                <td>{{$Cli->cidade_cliente}}</td>


                <td><a href="" data-toggle="modal" data-target="#edit{{$Cli->id}}"><i
                            class="fa-solid fa-pen-to-square fa-2xl"></i></a></td>

            </tr>

        </tbody>
      





        <div class="modal fade" id="edit{{$Cli->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Editar Cliente </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ asset('editar_cliente') }}/{{$Cli->id}}">
                            @csrf
                            <div class="row">

                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-secondary">Nome</label>
                                        <input id="name" type="text"
                                            class="form-control @error('name') is-invalid @enderror" name="name"
                                            value="{{$Cli->nome_cliente}}" required autocomplete="name" autofocus
                                            placeholder="Informe o Nome do Cliente">

                                        @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-secondary">Email</label>
                                        <input id="email" type="email"
                                            class="form-control @error('email') is-invalid @enderror" name="email"
                                            value="{{$Cli->email_cliente}}" required autocomplete="email"
                                            placeholder="Informe o Email do Cliente">

                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-secondary">Telefone</label>
                                        <input id="name" type="text"
                                            class="form-control @error('Telefone') is-invalid @enderror" name="Telefone"
                                            value="{{$Cli->telefone_cliente}}" required autocomplete="name" autofocus
                                            placeholder="Informe o Telefone do Cliente">

                                        @error('Telefone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-secondary">BI / Passaporte</label>
                                        <input id="name" type="text"
                                            class="form-control @error('bi') is-invalid @enderror" name="bi"
                                            value="{{$Cli->bi_cliente}}" required autocomplete="bi" autofocus
                                            placeholder="Informe a Identidade do Cliente">

                                        @error('bi')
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
                                            value="{{$Cli->casa_cliente}}" required autocomplete="bi" autofocus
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
                                            value="{{$Cli->bairro_cliente}}" required autocomplete="bi" autofocus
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
                                            value="{{$Cli->cidade_cliente}}" required autocomplete="bi" autofocus
                                            placeholder="Informe a Cidade do Cliente">

                                        @error('Cidade')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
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
                                Salvar Configurações
                            </button>
                            <a href="{{route('cliente')}}" class="btn btn-danger btn-block mt-2">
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


<div class="container">
    {{$Cliente->links()}}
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