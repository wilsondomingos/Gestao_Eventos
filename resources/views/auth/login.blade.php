





<!--_______________________________________________________ Aqui ________________________________________-->

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Thay Eventos</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.css" rel="stylesheet">

</head>

<body class="" >

    <div class="container">
        <div class="text-center">
            <h1 class="h4 text-white mb-2 mt-4 text-primary" style=" font-weight: bolder;">Thay <b style="color: black; font-weight: bolder;"> Eventos></b></h1>
            <h1 class="h4 " style=" font-weight: bolder; color: #000; font-size: 10px; margin-left: 60px;">Aluguer de Brinquedos</h1>
        </div>
        </div>
        <!-- Outer Row -->
        <div class="row justify-content-center ">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block  bg-gradient-primary">
                                <p style="color: white; font-size: 30px; 
                                margin-left: 14px; margin-top: 15px; font-weight: bolder;" >Brinque Mais!</p>
                                <hr style="background-color: white; margin-left: 1vw;">
                                <h6 style="color: white; margin: 10px; text-align: justify; font-size: 10px;">O presente instrumento tem como objeto a prestação de serviços de recreação infantil,
                                     incluindo brincadeiras, teatro de fantoches, pintura facial e entre outras atividades</h6>
                               
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Entrar Com Sua Conta</h1>
                                    </div>







                                <form method="POST" class="user" action="{{ route('login') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input id="email" type="email"
                                                    class="form-control form-control-user @error('email') is-invalid @enderror"
                                                    name="email" value="{{ old('email') }}" required
                                                    autocomplete="email" autofocus>
                                                @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label>Senha</label>
                                                <input id="password" type="password"
                                                    class="form-control form-control-user @error('password') is-invalid @enderror"
                                                    name="password" required autocomplete="current-password">

                                                @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="custom-control custom-checkbox mb-3">
                                                <input class="form-check-input" type="checkbox" name="remember"
                                                    id="remember" {{ old('remember') ? 'checked' : '' }}>

                                                <label class="custom-control-label" for="remember">
                                                    Lembrar-me
                                                </label>
                                               
                                            </div>
                                        </div>
                                     
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                       
                                                <button type="submit"class="btn btn-primary btn-user btn-block"">
                                                    Entrar
                                                </button>

                                               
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

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>