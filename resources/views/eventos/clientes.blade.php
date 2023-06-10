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
                    <div class="modal-content" style="width: 70vw; position: relative; right: 10vw;">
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
                                            <label class="text-danger">* Nome</label>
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
                                                value="{{ old('email') }}"  autocomplete="email"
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
                                                name="Telefone" value="{{ old('Telefone') }}" 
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
                                                value="{{ old('bi') }}"  autocomplete="bi" autofocus
                                                placeholder="Informe a Identidade do Cliente">

                                            @error('bi')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class=" mb-0 text-white">Estado Cívil</label>
                                        <div class="form-group">


                                            <select class="form-control  @error('estado_civil') is-invalid @enderror"
                                                name="estado_civil" id="">
                                                <option value="">Estado Cívil</option>
                                                <option value="Casado">Casado</option>
                                                <option value="Divorciado">Divorciado</option>
                                                <option value="Solteiro">Solteiro</option>
                                                <option value="Viúvo">Viúvo</option>

                                            </select>
                                            @error('estado_civil')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="text-secondary">Profissão</label>
                                            <input id="profissao" type="text"
                                                class="form-control @error('profissao') is-invalid @enderror"
                                                name="profissao" value="{{ old('profissao') }}" 
                                                autocomplete="Casa" autofocus
                                                placeholder="Informe a profissão do cliente">

                                            @error('Casa')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-lg-12">
                                        <label class=" mb-0 text-white">Nacionalidade</label>
                                        <div class="form-group">


                                            <select class="form-control  @error('nacionalidade') is-invalid @enderror"
                                            name="nacionalidade" id="">
                                            <option value="">Nacionalidade</option>
                                            <option value="Angolano">Angola</option>
                                            <option value="Portugues">Portugal</option>
                                            <option value="Brasileiro">Brasil</option>
                                            <option value="Arubano">Aruba</option>
                                            <option value="Afegão">Afeganistão</option>
                                            <option value="Anguilla">Anguilla</option>
                                            <option value="Ilhas Aland">Ilhas Aland</option>
                                            <option value="Albânia">Albânia</option>
                                            <option value="Andorra">Andorra</option>
                                            <option value="Antilhas Holandesas">Antilhas Holandesas</option>
                                            <option value="Emiratos Árabes Unidos">Emiratos Árabes Unidos</option>
                                            <option value="Argentino">Argentina</option>
                                            <option value="Arménio">Arménia</option>
                                            <option value="Samoa Americana">Samoa Americana</option>
                                            <option value="Antártida">Antártida</option>
                                            <option value="Territórios Franceses do Sul">Territórios Franceses do Sul</option>
                                            <option value="Antigua e Barbuda">Antigua e Barbuda</option>
                                            <option value="Austricao">Austrália</option>
                                            <option value="Áustria">Áustria</option>
                                            <option value="Azerbaijão">Azerbaijão</option>
                                            <option value="Burundi">Burundi</option>
                                            <option value="Bélga">Bélgica</option>
                                            <option value="Benim">Benim</option>
                                            <option value="Burquina Faso">Burquina Faso</option>
                                            <option value="Bangladesh">Bangladesh</option>
                                            <option value="Bulgária">Bulgária</option>
                                            <option value="Barém">Barém</option>
                                            <option value="Bahamas">Bahamas</option>
                                            <option value="Bósnia Herzegovina">Bósnia e Herzegovina</option>
                                            <option value="Bielorrússia">Bielorrússia</option>
                                            <option value="Belize">Belize</option>
                                            <option value="Bermudas">Bermudas</option>
                                            <option value="Bolívia">Bolívia</option>
                                            <option value="Barbados">Barbados</option>
                                            <option value="Brunei Darussalam">Brunei Darussalam</option>
                                            <option value="Butão">Butão</option>
                                            <option value="Ilha Bouvet">Ilha Bouvet</option>
                                            <option value="Botsuana">Botsuana</option>
                                            <option value="República Centro-Africana">República Centro-Africana</option>
                                            <option value="Canadense">Canadá</option>
                                            <option value="Ilhas Keeling">Ilhas Keeling</option>
                                            <option value="Sueco">Suíça</option>
                                            <option value="Chileno">Chile</option>
                                            <option value="Chinês">China</option>
                                            <option value="Marfinense">Costa do Marfim</option>
                                            <option value="Camarones">Camarões</option>
                                            <option value="Congoles">República Democrática do Congo</option>
                                            <option value="Congo">Congo</option>
                                            <option value="Ilhas Cook">Ilhas Cook</option>
                                            <option value="Colômbia">Colômbia</option>
                                            <option value="Comores">Comores</option>
                                            <option value="Cabo Verdiano">Cabo Verde</option>
                                            <option value="Costa Riquense">Costa Rica</option>
                                            <option value="Cubano">Cuba</option>
                                            <option value="Ilhas Christmas">Ilhas Christmas</option>
                                            <option value="Ilhas Cayman">Ilhas Cayman</option>
                                            <option value="Chipre">Chipre</option>
                                            <option value="Checo">República Checa</option>
                                         
                                            <option value="Alemão">Alemanha</option>
                                            <option value="Dijibuti">Dijibuti</option>
                                            <option value="Dominiques">Dominica</option>
                                            
                                            <option value="República Dominicana">República Dominicana</option>
                                            <option value="Argélino">Argélia</option>
                                            <option value="Equatoriano">Equador</option>
                                            <option value="Egipcio">Egipto</option>
                                            <option value="Eritreo">Eritreia</option>
                                            <option value="Sahara Ocidental">Sahara Ocidental</option>
                                            <option value="Espanhois">Espanha</option>
                                            <option value="Estónia">Estónia</option>
                                            <option value="Etiópe">Etiópia</option>
                                            <option value="Finlândes">Finlândia</option>
                                            <option value="Fiji">Fiji</option>
                                            <option value="lhas Falkland">Ilhas Falkland</option>
                                            <option value="Frances">França</option>
                                            <option value="Ilhas Faroé">Ilhas Faroé</option>
                                            <option value="Micronésia">Micronésia</option>
                                            <option value="França Metropolitana">França Metropolitana</option>
                                            <option value="Gabones">Gabão</option>
                                            <option value="Territórios Ingleses">Territórios Ingleses</option>
                                            <option value="Reino Unido - Nacionais">Reino Unido - Nacionais</option>
                                            <option value="Reino Unido - Cidadão no estrangeiro">Reino Unido - Cidadão no estrangeiro</option>
                                            <option value="Reino Unido - Protegido">Reino Unido - Protegido</option>
                                            <option value="Reino Unido - Cidadão">Reino Unido - Cidadão</option>
                                            <option value="Reino Unido - Sujeito">Reino Unido - Sujeito</option>
                                            <option value="Geórgia">Geórgia</option>
                                            <option value="Guernsey">Guernsey</option>
                                            <option value="Ganes">Gana</option>
                                            <option value="Gibraltar">Gibraltar</option>
                                            <option value="Guiniense">Guiné</option>
                                            <option value="Guadalupe">Guadalupe</option>
                                            <option value="Gâmbiano">Gâmbia</option>
                                            <option value="Guiniense-Bissau">Guiné-Bissau</option>
                                            <option value="Guiniense Equatorial">Guiné Equatorial</option>

                                            <option value="Grégo">Grécia</option>
                                            <option value="Granada">Granada</option>
                                            <option value="Gronelândia">Gronelândia</option>
                                            <option value="Guatemala">Guatemala</option>
                                            <option value="Guiana Francesa">Guiana Francesa</option>
                                            <option value="Guam">Guam</option>
                                            <option value="Guiana">Guiana</option>
                                            <option value="Ilhas Heard & MacDonald">Ilhas Heard & MacDonald</option>
                                            <option value="Honduras">Honduras</option>
                                            <option value="Croáta">Croácia</option>
                                            <option value="Haiti">Haiti</option>
                                            <option value="Hungaro">Hungria</option>
                                            <option value="Indonésia">Indonésia</option>
                                            <option value="Ilha Man">Ilha Man</option>
                                            <option value="Indiano">India</option>
                                            <option value="Território Inglês do Oceano Indic">Território Inglês do Oceano Indico</option>
                                            <option value="Irlandese">Irlanda</option>
                                            <option value="Iraniano">Irão</option>
                                            <option value="Iraque">Iraque</option>
                                            <option value="Islândia">Islândia</option>
                                            <option value="Israelita">Israel</option>
                                            <option value="Itáliano">Itália</option>
                                            <option value="Jamaica">Jamaica</option>
                                            <option value="Jersey">Jersey</option>
                                            <option value="Jordânia">Jordânia</option>
                                            <option value="Japonese">Japão</option>
                                            <option value="Cazaquistão">Cazaquistão</option>
                                            <option value="Quéniano">Quénia</option>
                                            <option value="Quirguistão">Quirguistão</option>
                                            <option value="Cambodja">Cambodja</option>
                                            <option value="Quiribati">Quiribati</option>
                                            <option value="São Cristóvão e Nevis">São Cristóvão e Nevis</option>
                                            <option value="Coreia do Sul">Coreia do Sul</option>

                                            <option value="Kuwait">Kuwait</option>
                                            <option value="Laos">Laos</option>
                                            <option value="Líbanesw">Líbano</option>
                                            <option value="Libériano">Libéria</option>
                                            <option value="Líbio">Líbia</option>
                                            <option value="Santa Lúcia">Santa Lúcia</option>
                                            <option value="Liechtenstein">Liechtenstein</option>
                                            <option value="Sri Lanca">Sri Lanca</option>
                                            <option value="Lesoto">Lesoto</option>
                                            <option value="Lituânia">Lituânia</option>
                                            <option value="Luxemburgo">Luxemburgo</option>
                                            <option value="Letónia">Letónia</option>
                                            <option value="Marrocquino">Marrocos</option>
                                            <option value="Mónaco">Mónaco</option>
                                            <option value="Moldávia">Moldávia</option>
                                            <option value="Madagáscar">Madagáscar</option>
                                            <option value="Maldivas">Maldivas</option>
                                            <option value="Méxicano">México</option>
                                            <option value="Ilhas Marshall">Ilhas Marshall</option>
                                            <option value="Macedônia">Macedônia</option>
                                            <option value="Maliano">Mali</option>
                                            <option value="Malta">Malta</option>
                                            <option value="Mianmar">Mianmar</option>
                                            <option value="Montenegro">Montenegro</option>
                                            <option value="Mongólia">Mongólia</option>
                                            <option value="Ilhas Mariana">Ilhas Mariana</option>
                                            <option value="Moçambicano">Moçambique</option>
                                            <option value="Mauritâniano">Mauritânia</option>
                                            <option value="Monserrate">Monserrate</option>
                                            <option value="Martinique">Martinique</option>
                                            <option value="Maurícias">Maurícias</option>
                                            <option value="Malaui">Malaui</option>
                                            <option value="Malásia">Malásia</option>
                                            <option value="Mayotte">Mayotte</option>
                                            <option value="Namíbiano">Namíbia</option>
                                            <option value="Nova Caledónia">Nova Caledónia</option>
                                            <option value="Nígerino">Níger</option>
                                            <option value="Ilha Norfolk">Ilha Norfolk</option>
                                            <option value="Nigériano">Nigéria</option>
                                            <option value="Nicarágua">Nicarágua</option>
                                            <option value="Niue">Niue</option>
                                            <option value="Holandese">Holanda</option>
                                            <option value="Noruegues">Noruega</option>
                                            <option value="Nepal">Nepal</option>
                                            <option value="Nauru">Nauru</option>

                                            <option value="Zona Neutra">Zona Neutra</option>
                                            <option value="Nova Zelândia">Nova Zelândia</option>
                                            <option value="Oman">Oman</option>
                                            <option value="Paquistanes">Paquistão</option>
                                            <option value="Panamá">Panamá</option>
                                            <option value="Ilhas Pitcair">Ilhas Pitcairn</option>
                                            <option value="Peru">Peru</option>
                                            <option value="Filipinos">Filipinas</option>
                                            <option value="Palau">Palau</option>
                                            <option value="Papua-Nova Guiné">Papua-Nova Guiné</option>
                                            <option value="Polaco">Polónia</option>
                                            <option value="Porto Rico">Porto Rico</option>
                                            <option value="Coreia do Norte">Coreia do Norte</option>
                                            <option value="Paraguai">Paraguai</option>
                                            <option value="Palestina">Palestina</option>
                                            <option value="Polinésia Francesa">Polinésia Francesa</option>

                                            <option value="Catar">Catar</option>
                                            <option value="Reunião">Reunião</option>
                                            <option value="Romenia">Romenia</option>
                                            <option value="Roménia">Roménia</option>
                                            <option value="Russo">Federação Russa</option>
                                            <option value="Ruandese">Ruanda</option>
                                            <option value="São Marino">São Marino</option>
                                            <option value="Arábe Sáudita">Arábia Sáudita</option>
                                            <option value="Sérvio ">Sérvia </option>
                                            <option value="Montenegro">Montenegro</option>
                                            <option value="Sudanese">Sudão</option>
                                            <option value="Senegalese">Senegal</option>
                                            <option value="Singapura">Singapura</option>
                                            <option value="Geórgia do Sul e Ilha do Sul de Sandwich">Geórgia do Sul e Ilha do Sul de Sandwich</option>
                                            <option value="Santa Helena">Santa Helena</option>
                                            <option value="Ilhas Svalbard e Jan Mayen">Ilhas Svalbard e Jan Mayen</option>
                                            <option value="Ilhas Salomão">Ilhas Salomão</option>
                                            <option value="Serra Leoa">Serra Leoa</option>
                                            <option value="El Salvador">El Salvador</option>
                                            <option value="São Marino">São Marino</option>
                                            <option value="Somália">Somália</option>
                                            <option value="St. Pierre and Miquelon">St. Pierre and Miquelon</option>
                                            <option value="Servia">Servia</option>
                                            <option value="São Toménse">São Tomé e Príncipe</option>
                                            <option value="Suriname">Suriname</option>
                                            <option value="Eslováco">Eslováquia</option>
                                            <option value="Eslovénia">Eslovénia</option>
                                            <option value="Suéco">Suécia</option>
                                            <option value="Suazilândia">Suazilândia</option>
                                            <option value="Seicheles">Seicheles</option>
                                            <option value="Sírio">Síria</option>
                                            <option value="Ilhas Turks e Caicos">Ilhas Turks e Caicos</option>
                                            <option value="Chade">Chade</option>
                                            <option value="Togoles">Togo</option>
                                            <option value="Tailândes">Tailândia</option>
                                            <option value="Tajiquistão">Tajiquistão</option>
                                            <option value="Tokelau">Tokelau</option>
                                            <option value="Turquemanistão">Turquemanistão</option>
                                            <option value="Timor Leste">Timor Leste</option>
                                            <option value="Tonga">Tonga</option>
                                            <option value="Trindade e Tobago">Trindade e Tobago</option>
                                            <option value="Tunísino">Tunísia</option>
                                            <option value="Turco">Turquia</option>
                                            <option value="Tuvalu">Tuvalu</option>
                                            <option value="Tanzâniano">Tanzânia</option>
                                            <option value="Ugandes">Uganda</option>
                                            <option value="Ucrâniano">Ucrânia</option>
                                            <option value="Ilhas Menores dos EUA">Ilhas Menores dos EUA</option>
                                            <option value="Agência das Nações Unidas">Agência das Nações Unidas</option>
                                            <option value="Kosovo">Kosovo</option>
                                            <option value="Organização das Nações Unidas">Organização das Nações Unidas</option>
                                            <option value="Uruguaio">Uruguai</option>
                                            <option value="Américano">Estado Unidos da América</option>
                                            <option value="Uzbequistão">Uzbequistão</option>
                                            <option value="Vaticano">Vaticano</option>
                                            <option value="São Vicente e Granadinas">São Vicente e Granadinas</option>
                                            <option value="Venezuela">Venezuela</option>
                                            <option value="Ilhas Vírgens (GB)">Ilhas Vírgens (GB)</option>
                                            <option value="Ilhas Vírgens (EUA)">Ilhas Vírgens (EUA)</option>
                                            <option value="Vietnamita">Viet Nam</option>
                                            <option value="Vanuatu">Vanuatu</option>
                                            <option value="Ilhas Wallis & Futuna">Ilhas Wallis & Futuna</option>
                                            <option value="Samoa">Samoa</option>
                                            <option value="Ordem Militar de Malta">Ordem Militar de Malta</option>
                                            <option value="Pessoa sem Estado">Pessoa sem Estado</option>
                                            <option value="Refugiado, Convenção de 1951">Refugiado, Convenção de 1951</option>
                                            <option value="Refugiado, Outros">Refugiado, Outros</option>
                                            <option value="Nacionalidade não especificada">Nacionalidade não especificada</option>
                                            <option value="Iémen">Iémen</option>
                                            <option value="Sul Africano">Africa do Sul</option>
                                            <option value="Zimbabwe">Zimbabwe</option>
                                            <option value="Zambiano">Zambia</option>
                                            <option value="Zimbabue">Zimbabue</option>
                                      
                                            </datalist>

                                        </select>
                                            @error('nacionalidade')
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
                                                value="{{ old('Casa') }}"  autocomplete="Casa" autofocus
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
                                            <label class="text-secondary">Rua</label>
                                            <input id="rua" type="text"
                                                class="form-control @error('rua') is-invalid @enderror" name="rua"
                                                value="{{ old('rua') }}"  autocomplete="rua" autofocus
                                                placeholder="Informe a rua Cliente">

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
                                                value="{{ old('Bairro') }}"  autocomplete="bi" autofocus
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
                                                class="form-control " name="Cidade"
                                                value="{{ old('Cidade') }}"  autocomplete="bi" autofocus
                                                placeholder="Informe a Cidade do Cliente">

                                          
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <label class=" mb-0 text-danger">* Provincia</label>
                                        <div class="form-group">
                                            <select class="form-control  @error('provincia_id') is-invalid @enderror"
                                                name="provincia_id" id="">
                                                <option value="">Provincia</option>
                                                @if(isset($provincia))
                                                @foreach($provincia as $prov)
                                                <option value="{{$prov->id}}">{{$prov->provincia}}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                            @error('provincia_id')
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
                <th scope="col">Telefone</th>
                <th scope="col">BI / Passaporte</th>

                <th scope="col">Nacionalidade</th>
                <th scope="col">Estado Cívil</th>
                <th scope="col">Profissão</th>
            

                <th scope="col">Editar</th>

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


                <td>{{$Cli->nacionalidade_cliente}}</td>
                <td>{{$Cli->estado_civil_cliente}}</td>
                <td>{{$Cli->Profissao_cliente}}</td>
               

               
                
                <td><a href="" data-toggle="modal" data-target="#ver{{$Cli->id}}">
                        <i class="fa-solid fa-eye fa-2xl"></i></a></td>
                <td><a href="" data-toggle="modal" data-target="#edit{{$Cli->id}}"><i
                            class="fa-solid fa-pen-to-square fa-2xl"></i></a></td>

            </tr>

        </tbody>


        <div class="modal fade" id="ver{{$Cli->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Detalhes do Cliente</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                       <p> Casa: {{$Cli->casa_cliente}}</p>
                         <p>Rua: {{$Cli->rua_cliente}}</p>
                         <p>Cidade: {{$Cli->bairro_cliente}}</p>
                           <p>Bairro: {{$Cli->cidade_cliente}}</p>

                        <p>Província: {{$Cli->provincia}}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Sair</button>
            
                        </div>
                    </div>
                </div>
            </div>



        <div class="modal fade" id="edit{{$Cli->id}}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="width: 70vw; position: relative; right: 10vw;">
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
                                            value="{{$Cli->email_cliente}}"  autocomplete="email"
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
                                            value="{{$Cli->telefone_cliente}}"  autocomplete="name" autofocus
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
                                            value="{{$Cli->bi_cliente}}"  autocomplete="bi" autofocus
                                            placeholder="Informe a Identidade do Cliente">

                                        @error('bi')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <label class=" mb-0 text-white">Estado Cívil</label>
                                    <div class="form-group">


                                        <select class="form-control  @error('estado_civil') is-invalid @enderror"
                                            name="estado_civil" id="">
                                            
                                            <option value="{{ $Cli->Profissao_cliente}}">{{ $Cli->estado_civil_cliente}}</option>
                                            <option value="Casado">Casado</option>
                                            <option value="Divorciado">Divorciado</option>
                                            <option value="Solteiro">Solteiro</option>
                                            <option value="Viúvo">Viúvo</option>

                                        </select>
                                        @error('estado_civil')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="text-secondary">Profissão</label>
                                        <input id="profissao" type="text"
                                            class="form-control @error('profissao') is-invalid @enderror"
                                            name="profissao" value="{{ $Cli->Profissao_cliente}}"  autocomplete="Casa"
                                            autofocus placeholder="Informe a profissão do cliente">

                                        @error('Casa')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-lg-12">
                                    <label class=" mb-0 text-white">Nacionalidade</label>
                                    <div class="form-group">


                                        <select class="form-control  @error('nacionalidade') is-invalid @enderror"
                                            name="nacionalidade" id="">
                                            <option value="{{$Cli->nacionalidade_cliente}}">{{ $Cli->nacionalidade_cliente}}</option>
                                            <option value="Angolano">Angola</option>
                                            <option value="Portugues">Portugal</option>
                                            <option value="Brasileiro">Brasil</option>
                                            <option value="Arubano">Aruba</option>
                                            <option value="Afegão">Afeganistão</option>
                                            <option value="Anguilla">Anguilla</option>
                                            <option value="Ilhas Aland">Ilhas Aland</option>
                                            <option value="Albânia">Albânia</option>
                                            <option value="Andorra">Andorra</option>
                                            <option value="Antilhas Holandesas">Antilhas Holandesas</option>
                                            <option value="Emiratos Árabes Unidos">Emiratos Árabes Unidos</option>
                                            <option value="Argentino">Argentina</option>
                                            <option value="Arménio">Arménia</option>
                                            <option value="Samoa Americana">Samoa Americana</option>
                                            <option value="Antártida">Antártida</option>
                                            <option value="Territórios Franceses do Sul">Territórios Franceses do Sul</option>
                                            <option value="Antigua e Barbuda">Antigua e Barbuda</option>
                                            <option value="Austricao">Austrália</option>
                                            <option value="Áustria">Áustria</option>
                                            <option value="Azerbaijão">Azerbaijão</option>
                                            <option value="Burundi">Burundi</option>
                                            <option value="Bélga">Bélgica</option>
                                            <option value="Benim">Benim</option>
                                            <option value="Burquina Faso">Burquina Faso</option>
                                            <option value="Bangladesh">Bangladesh</option>
                                            <option value="Bulgária">Bulgária</option>
                                            <option value="Barém">Barém</option>
                                            <option value="Bahamas">Bahamas</option>
                                            <option value="Bósnia Herzegovina">Bósnia e Herzegovina</option>
                                            <option value="Bielorrússia">Bielorrússia</option>
                                            <option value="Belize">Belize</option>
                                            <option value="Bermudas">Bermudas</option>
                                            <option value="Bolívia">Bolívia</option>
                                            <option value="Barbados">Barbados</option>
                                            <option value="Brunei Darussalam">Brunei Darussalam</option>
                                            <option value="Butão">Butão</option>
                                            <option value="Ilha Bouvet">Ilha Bouvet</option>
                                            <option value="Botsuana">Botsuana</option>
                                            <option value="República Centro-Africana">República Centro-Africana</option>
                                            <option value="Canadense">Canadá</option>
                                            <option value="Ilhas Keeling">Ilhas Keeling</option>
                                            <option value="Sueco">Suíça</option>
                                            <option value="Chileno">Chile</option>
                                            <option value="Chinês">China</option>
                                            <option value="Marfinense">Costa do Marfim</option>
                                            <option value="Camarones">Camarões</option>
                                            <option value="Congoles">República Democrática do Congo</option>
                                            <option value="Congo">Congo</option>
                                            <option value="Ilhas Cook">Ilhas Cook</option>
                                            <option value="Colômbia">Colômbia</option>
                                            <option value="Comores">Comores</option>
                                            <option value="Cabo Verdiano">Cabo Verde</option>
                                            <option value="Costa Riquense">Costa Rica</option>
                                            <option value="Cubano">Cuba</option>
                                            <option value="Ilhas Christmas">Ilhas Christmas</option>
                                            <option value="Ilhas Cayman">Ilhas Cayman</option>
                                            <option value="Chipre">Chipre</option>
                                            <option value="Checo">República Checa</option>
                                         
                                            <option value="Alemão">Alemanha</option>
                                            <option value="Dijibuti">Dijibuti</option>
                                            <option value="Dominiques">Dominica</option>
                                            
                                            <option value="República Dominicana">República Dominicana</option>
                                            <option value="Argélino">Argélia</option>
                                            <option value="Equatoriano">Equador</option>
                                            <option value="Egipcio">Egipto</option>
                                            <option value="Eritreo">Eritreia</option>
                                            <option value="Sahara Ocidental">Sahara Ocidental</option>
                                            <option value="Espanhois">Espanha</option>
                                            <option value="Estónia">Estónia</option>
                                            <option value="Etiópe">Etiópia</option>
                                            <option value="Finlândes">Finlândia</option>
                                            <option value="Fiji">Fiji</option>
                                            <option value="lhas Falkland">Ilhas Falkland</option>
                                            <option value="Frances">França</option>
                                            <option value="Ilhas Faroé">Ilhas Faroé</option>
                                            <option value="Micronésia">Micronésia</option>
                                            <option value="França Metropolitana">França Metropolitana</option>
                                            <option value="Gabones">Gabão</option>
                                            <option value="Territórios Ingleses">Territórios Ingleses</option>
                                            <option value="Reino Unido - Nacionais">Reino Unido - Nacionais</option>
                                            <option value="Reino Unido - Cidadão no estrangeiro">Reino Unido - Cidadão no estrangeiro</option>
                                            <option value="Reino Unido - Protegido">Reino Unido - Protegido</option>
                                            <option value="Reino Unido - Cidadão">Reino Unido - Cidadão</option>
                                            <option value="Reino Unido - Sujeito">Reino Unido - Sujeito</option>
                                            <option value="Geórgia">Geórgia</option>
                                            <option value="Guernsey">Guernsey</option>
                                            <option value="Ganes">Gana</option>
                                            <option value="Gibraltar">Gibraltar</option>
                                            <option value="Guiniense">Guiné</option>
                                            <option value="Guadalupe">Guadalupe</option>
                                            <option value="Gâmbiano">Gâmbia</option>
                                            <option value="Guiniense-Bissau">Guiné-Bissau</option>
                                            <option value="Guiniense Equatorial">Guiné Equatorial</option>

                                            <option value="Grégo">Grécia</option>
                                            <option value="Granada">Granada</option>
                                            <option value="Gronelândia">Gronelândia</option>
                                            <option value="Guatemala">Guatemala</option>
                                            <option value="Guiana Francesa">Guiana Francesa</option>
                                            <option value="Guam">Guam</option>
                                            <option value="Guiana">Guiana</option>
                                            <option value="Ilhas Heard & MacDonald">Ilhas Heard & MacDonald</option>
                                            <option value="Honduras">Honduras</option>
                                            <option value="Croáta">Croácia</option>
                                            <option value="Haiti">Haiti</option>
                                            <option value="Hungaro">Hungria</option>
                                            <option value="Indonésia">Indonésia</option>
                                            <option value="Ilha Man">Ilha Man</option>
                                            <option value="Indiano">India</option>
                                            <option value="Território Inglês do Oceano Indic">Território Inglês do Oceano Indico</option>
                                            <option value="Irlandese">Irlanda</option>
                                            <option value="Iraniano">Irão</option>
                                            <option value="Iraque">Iraque</option>
                                            <option value="Islândia">Islândia</option>
                                            <option value="Israelita">Israel</option>
                                            <option value="Itáliano">Itália</option>
                                            <option value="Jamaica">Jamaica</option>
                                            <option value="Jersey">Jersey</option>
                                            <option value="Jordânia">Jordânia</option>
                                            <option value="Japonese">Japão</option>
                                            <option value="Cazaquistão">Cazaquistão</option>
                                            <option value="Quéniano">Quénia</option>
                                            <option value="Quirguistão">Quirguistão</option>
                                            <option value="Cambodja">Cambodja</option>
                                            <option value="Quiribati">Quiribati</option>
                                            <option value="São Cristóvão e Nevis">São Cristóvão e Nevis</option>
                                            <option value="Coreia do Sul">Coreia do Sul</option>

                                            <option value="Kuwait">Kuwait</option>
                                            <option value="Laos">Laos</option>
                                            <option value="Líbanesw">Líbano</option>
                                            <option value="Libériano">Libéria</option>
                                            <option value="Líbio">Líbia</option>
                                            <option value="Santa Lúcia">Santa Lúcia</option>
                                            <option value="Liechtenstein">Liechtenstein</option>
                                            <option value="Sri Lanca">Sri Lanca</option>
                                            <option value="Lesoto">Lesoto</option>
                                            <option value="Lituânia">Lituânia</option>
                                            <option value="Luxemburgo">Luxemburgo</option>
                                            <option value="Letónia">Letónia</option>
                                            <option value="Marrocquino">Marrocos</option>
                                            <option value="Mónaco">Mónaco</option>
                                            <option value="Moldávia">Moldávia</option>
                                            <option value="Madagáscar">Madagáscar</option>
                                            <option value="Maldivas">Maldivas</option>
                                            <option value="Méxicano">México</option>
                                            <option value="Ilhas Marshall">Ilhas Marshall</option>
                                            <option value="Macedônia">Macedônia</option>
                                            <option value="Maliano">Mali</option>
                                            <option value="Malta">Malta</option>
                                            <option value="Mianmar">Mianmar</option>
                                            <option value="Montenegro">Montenegro</option>
                                            <option value="Mongólia">Mongólia</option>
                                            <option value="Ilhas Mariana">Ilhas Mariana</option>
                                            <option value="Moçambicano">Moçambique</option>
                                            <option value="Mauritâniano">Mauritânia</option>
                                            <option value="Monserrate">Monserrate</option>
                                            <option value="Martinique">Martinique</option>
                                            <option value="Maurícias">Maurícias</option>
                                            <option value="Malaui">Malaui</option>
                                            <option value="Malásia">Malásia</option>
                                            <option value="Mayotte">Mayotte</option>
                                            <option value="Namíbiano">Namíbia</option>
                                            <option value="Nova Caledónia">Nova Caledónia</option>
                                            <option value="Nígerino">Níger</option>
                                            <option value="Ilha Norfolk">Ilha Norfolk</option>
                                            <option value="Nigériano">Nigéria</option>
                                            <option value="Nicarágua">Nicarágua</option>
                                            <option value="Niue">Niue</option>
                                            <option value="Holandese">Holanda</option>
                                            <option value="Noruegues">Noruega</option>
                                            <option value="Nepal">Nepal</option>
                                            <option value="Nauru">Nauru</option>

                                            <option value="Zona Neutra">Zona Neutra</option>
                                            <option value="Nova Zelândia">Nova Zelândia</option>
                                            <option value="Oman">Oman</option>
                                            <option value="Paquistanes">Paquistão</option>
                                            <option value="Panamá">Panamá</option>
                                            <option value="Ilhas Pitcair">Ilhas Pitcairn</option>
                                            <option value="Peru">Peru</option>
                                            <option value="Filipinos">Filipinas</option>
                                            <option value="Palau">Palau</option>
                                            <option value="Papua-Nova Guiné">Papua-Nova Guiné</option>
                                            <option value="Polaco">Polónia</option>
                                            <option value="Porto Rico">Porto Rico</option>
                                            <option value="Coreia do Norte">Coreia do Norte</option>
                                            <option value="Paraguai">Paraguai</option>
                                            <option value="Palestina">Palestina</option>
                                            <option value="Polinésia Francesa">Polinésia Francesa</option>

                                            <option value="Catar">Catar</option>
                                            <option value="Reunião">Reunião</option>
                                            <option value="Romenia">Romenia</option>
                                            <option value="Roménia">Roménia</option>
                                            <option value="Russo">Federação Russa</option>
                                            <option value="Ruandese">Ruanda</option>
                                            <option value="São Marino">São Marino</option>
                                            <option value="Arábe Sáudita">Arábia Sáudita</option>
                                            <option value="Sérvio ">Sérvia </option>
                                            <option value="Montenegro">Montenegro</option>
                                            <option value="Sudanese">Sudão</option>
                                            <option value="Senegalese">Senegal</option>
                                            <option value="Singapura">Singapura</option>
                                            <option value="Geórgia do Sul e Ilha do Sul de Sandwich">Geórgia do Sul e Ilha do Sul de Sandwich</option>
                                            <option value="Santa Helena">Santa Helena</option>
                                            <option value="Ilhas Svalbard e Jan Mayen">Ilhas Svalbard e Jan Mayen</option>
                                            <option value="Ilhas Salomão">Ilhas Salomão</option>
                                            <option value="Serra Leoa">Serra Leoa</option>
                                            <option value="El Salvador">El Salvador</option>
                                            <option value="São Marino">São Marino</option>
                                            <option value="Somália">Somália</option>
                                            <option value="St. Pierre and Miquelon">St. Pierre and Miquelon</option>
                                            <option value="Servia">Servia</option>
                                            <option value="São Toménse">São Tomé e Príncipe</option>
                                            <option value="Suriname">Suriname</option>
                                            <option value="Eslováco">Eslováquia</option>
                                            <option value="Eslovénia">Eslovénia</option>
                                            <option value="Suéco">Suécia</option>
                                            <option value="Suazilândia">Suazilândia</option>
                                            <option value="Seicheles">Seicheles</option>
                                            <option value="Sírio">Síria</option>
                                            <option value="Ilhas Turks e Caicos">Ilhas Turks e Caicos</option>
                                            <option value="Chade">Chade</option>
                                            <option value="Togoles">Togo</option>
                                            <option value="Tailândes">Tailândia</option>
                                            <option value="Tajiquistão">Tajiquistão</option>
                                            <option value="Tokelau">Tokelau</option>
                                            <option value="Turquemanistão">Turquemanistão</option>
                                            <option value="Timor Leste">Timor Leste</option>
                                            <option value="Tonga">Tonga</option>
                                            <option value="Trindade e Tobago">Trindade e Tobago</option>
                                            <option value="Tunísino">Tunísia</option>
                                            <option value="Turco">Turquia</option>
                                            <option value="Tuvalu">Tuvalu</option>
                                            <option value="Tanzâniano">Tanzânia</option>
                                            <option value="Ugandes">Uganda</option>
                                            <option value="Ucrâniano">Ucrânia</option>
                                            <option value="Ilhas Menores dos EUA">Ilhas Menores dos EUA</option>
                                            <option value="Agência das Nações Unidas">Agência das Nações Unidas</option>
                                            <option value="Kosovo">Kosovo</option>
                                            <option value="Organização das Nações Unidas">Organização das Nações Unidas</option>
                                            <option value="Uruguaio">Uruguai</option>
                                            <option value="Américano">Estado Unidos da América</option>
                                            <option value="Uzbequistão">Uzbequistão</option>
                                            <option value="Vaticano">Vaticano</option>
                                            <option value="São Vicente e Granadinas">São Vicente e Granadinas</option>
                                            <option value="Venezuela">Venezuela</option>
                                            <option value="Ilhas Vírgens (GB)">Ilhas Vírgens (GB)</option>
                                            <option value="Ilhas Vírgens (EUA)">Ilhas Vírgens (EUA)</option>
                                            <option value="Vietnamita">Viet Nam</option>
                                            <option value="Vanuatu">Vanuatu</option>
                                            <option value="Ilhas Wallis & Futuna">Ilhas Wallis & Futuna</option>
                                            <option value="Samoa">Samoa</option>
                                            <option value="Ordem Militar de Malta">Ordem Militar de Malta</option>
                                            <option value="Pessoa sem Estado">Pessoa sem Estado</option>
                                            <option value="Refugiado, Convenção de 1951">Refugiado, Convenção de 1951</option>
                                            <option value="Refugiado, Outros">Refugiado, Outros</option>
                                            <option value="Nacionalidade não especificada">Nacionalidade não especificada</option>
                                            <option value="Iémen">Iémen</option>
                                            <option value="Sul Africano">Africa do Sul</option>
                                            <option value="Zimbabwe">Zimbabwe</option>
                                            <option value="Zambiano">Zambia</option>
                                            <option value="Zimbabue">Zimbabue</option>
                                      
                                            </datalist>

                                        </select>
                                        @error('nacionalidade')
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
                                            value="{{$Cli->casa_cliente}}"  autocomplete="bi" autofocus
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
                                            <label class="text-secondary">Rua</label>
                                            <input id="rua" type="text"
                                                class="form-control @error('rua') is-invalid @enderror" name="rua"
                                                value="{{$Cli->rua_cliente}}"  autocomplete="rua" autofocus
                                                placeholder="Informe a rua Cliente">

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
                                            value="{{$Cli->bairro_cliente}}"  autocomplete="bi" autofocus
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
                                            class="form-control " name="Cidade"
                                            value="{{$Cli->cidade_cliente}}"  autocomplete="bi" autofocus
                                            placeholder="Informe a Cidade do Cliente">

                                      
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                  
                                    <div class="form-group">
                                        <select class="form-control  @error('provincia_id') is-invalid @enderror"
                                            name="provincia_id" id="">
                                            <option value="{{$Cli->provincia_id}}">{{$Cli->provincia}}</option>
                                            @if(isset($provincia))
                                            @foreach($provincia as $prov)
                                            <option value="{{$prov->id}}">{{$prov->provincia}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        @error('provincia_id')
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
            </div>

        </div>
    </div>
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