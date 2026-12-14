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
                       
                       
<div class="card-body p-4">
    <div class="text-center w-75 m-auto">
       <img  src="{{asset('assets/images/users/' .$colaborador->avatar)}}" height="64" class="rounded-circle shadow" alt="profile-image">

        <h4 class="text-dark-50 text-center mt-3 fw-bold">Ola! {{ explode(' ', $colaborador->name)[0] }}</h4>
        <p class="text-muted mb-4">Redefina A Sua Palavra Passe de Acesso</p>
    </div>

    <form class="user" name="login" id="login" action="{{ route('welcome.forget.redefinir') }}" method="POST">
    @csrf
    <input type="hidden" name="colaborador" value="{{$colaborador->id}}">
    
    <div class="mb-3">
        <label for="code" class="form-label">Codigo de Verificação</label>
        <input name="code" class="form-control" type="text" required="" id="code" placeholder="Coloque o Código para Autenticar">
    </div>

    <div class="mb-3">
        <label for="senha" class="form-label">Nova Palavra Passe</label>
        <div class="input-group input-group-merge">
            <input type="password" id="senha" class="form-control" name="senha" required placeholder="Coloque sua palavra passe">
            <div class="input-group-text" data-password="false">
                <span class="password-eye"></span>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="re_senha" class="form-label">Repetir A Palavra Passe</label>
        <div class="input-group input-group-merge">
            <input type="password" id="re_senha" class="form-control" name="re_senha" required placeholder="Coloque sua palavra passe">
            <div class="input-group-text" data-password="false">
                <span class="password-eye"></span>
            </div>
        </div>
    </div>

    <div id="code-error" class="mb-3 text-danger"></div>
    <div id="password-error" class="mb-3 text-danger"></div>

    <div class="mb-0 text-center">
        <button class="btn btn-primary" type="submit" onclick="return validateForm()">Redefinir Senha</button>
    </div>

    <script>
        function validateForm() {
            var code = document.getElementById("code").value;
            var senha = document.getElementById("senha").value;
            var reSenha = document.getElementById("re_senha").value;

            // Check if code is in $credencials->code_verifly
            var credencialsCodes = @json($credencials->pluck('code_verifly')->toArray());
            if (!credencialsCodes.includes(code)) {
                document.getElementById("code-error").innerHTML = "Código de verificação inválido.";
                return false;
            }
            // Check if passwords match
            if (senha !== reSenha) {
                document.getElementById("password-error").innerHTML = "As senhas não coincidem.";
                return false;
            }

            // Check if password has at least 6 characters and includes letters, numbers, or symbols
            var regex = /^(?=.*[A-Za-z])(?=.*\d|[@.]).{6,}$/;
            if (!regex.test(senha)) {
                document.getElementById("password-error").innerHTML = "A senha deve ter pelo menos seis caracteres e incluir letras, números ou os símbolos '@' ou '.'.";
                return false;
            }

            // Clear previous error messages
            document.getElementById("code-error").innerHTML = "";
            document.getElementById("password-error").innerHTML = "";

            // Rest of the validation logic for passwords
            // ...

            return true;
        }
    </script>
</form>


</div>



								
                                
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

