@component('componente_header')
@endcomponent
<div class="content-page">
  

       

<div class="container-fluid d-flex d-flex justify-content-between">

<div class="header-title">
            <h4 class="card-title">Utilizadores</h4>
       
</div>
<a href="#" type="button" data-toggle="modal" data-target="#add"><i
                        class="fa-solid fa-circle-plus fa-2xl"></i> </a>
                        

    </div>
    <div class="container">
    @include('flash::message')

   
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
                    <th scope="col">Nome Completo</th>
                    <th scope="col">Email</th>

                    <th scope="col">Nivel de Acesso</th>

                    <th scope="col">Editar</th>

                </tr>
            </thead>
            @if(isset($user))
            @foreach($user as $us)
            <tbody>
                <tr>

                    <td>{{$us->name}}</td>
                    <td>{{$us->email}}</td>
                    @foreach ($acesso as $aces)
                    @if($aces->id == $us->acesso_id)
                    <td>{{$aces->nome_acesso}}</td>
                    @endif
                    @endforeach


                    <td><a href="" data-toggle="modal" data-target="#edit{{$us->id}}"><i
                                class="fa-solid fa-pen-to-square fa-2xl"></i></a></td>

                </tr>

            </tbody>






            <div class="modal fade" id="edit{{$us->id}}" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="width: 70vw; position: relative; right: 10vw;">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Editar Utilizador </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="{{ asset('editar_utilizador') }}/{{$us->id}}">
                                @csrf
                                <div class="row">

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Nome</label>
                                            <input id="name" type="text"
                                                class="form-control @error('name') is-invalid @enderror" name="name" 
                                                value="{{$us->name}}">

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
                                                value="{{ $us->email }}" >

                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class=" mb-0 text-white">Nivel de Acesso</label>
                                        <div class="form-group">
                                            {{-- carregar niveis de uma tb_niveis_acesso --}}

                                            <select class="form-control  @error('acesso_id') is-invalid @enderror"
                                                name="acesso_id" id="">
                                               
                                                @foreach ($acesso as $aces)
                                                @if($aces->id == $us->acesso_id)
                                                <option value="{{ $aces->id }}">{{ $aces->nome_acesso }}</option>
                                                @endif
                                                @endforeach

                                                @foreach ($acesso as $aces)
                                                @if($aces->id != $us->acesso_id)
                                                <option value="{{ $aces->id }}">{{ $aces->nome_acesso }}</option>
                                                @endif
                                                @endforeach

                                            </select>
                                            @error('acesso_id')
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
                                <a href="{{route('utilizador')}}" class="btn btn-danger btn-block mt-2">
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



        <div class="header-action">
            <div class="header-action mr-5">
               


                <div class="modal fade" id="add" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content" style="width: 70vw; position: relative; right: 10vw;">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Registar Utilizadores</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="">
                                <form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <div class="row">

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">Nome</label>
                                                <input id="name" type="text"
                                                    class="form-control @error('name') is-invalid @enderror" name="name"
                                                    value="{{ old('name') }}" required autocomplete="name" autofocus
                                                    placeholder="Informe o Nome do utilizador">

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
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    name="email" value="{{ old('email') }}" required
                                                    autocomplete="email" placeholder="Informe o Email do utilizador">

                                                @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <label class=" mb-0 text-white">Nivel de Acesso</label>
                                            <div class="form-group">
                                                {{-- carregar niveis de uma tb_niveis_acesso --}}

                                                <select class="form-control  @error('acesso_id') is-invalid @enderror"
                                                    name="acesso_id" id="">
                                                    <option value="{{null}}">Nivel de Acesso</option>


                                                    @foreach ($acesso as $aces)

                                                    <option value="{{ $aces->id }}">{{ $aces->nome_acesso }}</option>

                                                    @endforeach

                                                </select>
                                                @error('acesso_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12 mt-2">
                                            <div class="form-group">
                                                <label class="text-secondary">Senha</label>
                                                <input id="password" type="password"
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    name="password" required autocomplete="new-password"
                                                    placeholder="Informe a Senha do Utilizador">

                                                @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-12 mt-2">
                                            <div class="form-group">
                                                <label class="text-secondary">Confirmar Senha</label>
                                                <input id="password-confirm" type="password" class="form-control"
                                                    name="password_confirmation" required autocomplete="new-password"
                                                    placeholder="Confirmar a Senha do utilizador">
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
                                    <a href="{{route('utilizador')}}" class="btn btn-danger btn-block mt-2">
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