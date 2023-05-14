@component('componente_header')
@endcomponent
<div class="container">
    @include('flash::message')

 
</div>
<div class="col-xl-12 col-md-12 mb-4">
    <div class="card  shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                 @if(isset($user))
                 @foreach($user as $user)
                 <p>Nome: {{$user->name}}</p>
                 <hr>
                 <p>Email: {{$user->email}}</p>
                 <hr>
                 <p>Nivel de Acesso: {{$user->nome_acesso}}</p>
                 @endforeach
                 @endif
                </div>


                <div class="modal-body" style="">
                <p>Alterar Senha</p>
                <form  action="{{asset('editar_perfil')}}" method="POST">

                    @csrf()
          
                    <div class="form-group">
                      <div class="container">
                        @include('flash::message')
                    
                     
                    </div>
                      <label for="formGroupExampleInput">Senha Antiga</label>
                     
                      <input type="password" class="form-control @error('senhaAntiga')is-invalid @enderror" name="senhaAntiga" id="formGroupExampleInput" placeholder="Insere a senha antiga">
                      @error('senhaAntiga')
                  <div class="invalid-feedback">
                    {{$message}}
                  </div>
                  @enderror
                    </div>
                    <div class="form-group">
                      <div class="container">
                        @include('flash::message')
                    
                     
                    </div>
                      <label for="formGroupExampleInput2">Senha Nova</label>
                      <input type="password" class="form-control @error('senhanova')is-invalid @enderror" name="senhanova" id="formGroupExampleInput2" placeholder="Insere a senha nova">
                      @error('senhanova')
                  <div class="invalid-feedback">
                    {{$message}}
                  </div>
                  @enderror
                    </div>
                    <div class="form-group">
                      <label for="formGroupExampleInput2">Confirmar Senha Nova</label>
                      <input type="password" class="form-control @error('confirmarSenha')is-invalid @enderror" name="confirmarSenha"id="formGroupExampleInput2" placeholder="Confirmar a senha nova">
                      @error('confirmarSenha')
                  <div class="invalid-feedback">
                    {{$message}}
                  </div>
                  @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                  </form>
                            </div>
            </div>

        </div>
    </div>
</div>

@component('componente_footer')
@endcomponent