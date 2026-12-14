<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <title>Multitel | SAD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Plataforma interativa de avaliacao de desempenho" name="description" />
    <meta content="Coderthemes" name="Manuel Dala" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/multitell.JPG') }}">
    <!-- App css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="light-style" />
    <link href="{{ asset('assets/css/app-dark.min.css') }}" rel="stylesheet" type="text/css" id="dark-style" />
</head>
<body class="loading authentication-bg" data-layout-config='{"leftSideBarTheme":"dark","layoutBoxed":false, "leftSidebarCondensed":false, "leftSidebarScrollable":false,"darkMode":false, "showRightSidebarOnStart": true}'>

    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-4 col-lg-5">
                <div class="card">
                             <!-- Logo -->
                        <div class="card-header pt-4 pb-4 text-center bg-primary">
                            <h3 class="text-white text-center pb-0 fw-bold">Sistema Integrado de Gestão Interna (S.I.G.I)</h3>
                        </div>
                        @foreach($colaboradores as $colaborador)
<div class="card-body p-4">
    <div class="text-center w-75 m-auto">
       <img  src="{{asset('assets/images/users/' .$colaborador->avatar)}}" height="64" class="rounded-circle shadow" alt="profile-image">

        <h4 class="text-dark-50 text-center mt-3 fw-bold">Ola! {{ explode(' ', $colaborador->name)[0] }}</h4>
        <p class="text-muted mb-4">Coloque O Código de Verificação que Enviamos no Seu Email.</p>
    </div>

    <form class="user" name="login" id="login" action="{{ route('redefinir.code') }}" method="POST">
        @csrf
        <input type="hidden" name="colaborador" value="{{$colaborador->id}}">
        <div class="mb-3">
            <label for="password" class="form-label">Codigo de Verificação</label>
            <input name="code" class="form-control" type="text" required="" id="password" placeholder="Coloque o Código para Autenticar">
        </div>

        <div class="mb-0 text-center">
            <button class="btn btn-primary" type="submit">Log In</button>
        </div>
    </form>
</div>
@endforeach

								
                                
                            </div> <!-- end card-body-->
                        </div>
                        <!-- end card-->
                    <!-- end row -->
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->
    <footer class="footer footer-alt">
        2023 © <i>Direcção de Desenho & Inovação</i> - multitel.co.ao
    </footer>
    <!-- bundle -->
    <script src="{{ asset('assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
</body>
</html>
