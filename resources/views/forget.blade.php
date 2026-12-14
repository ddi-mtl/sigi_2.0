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
      <h4 class="text-dark-50 text-center mt-3 fw-bold">Ola Colega!</h4>
        <p class="text-muted mb-4">Coloque O Seu Email Corporativo Que Enviremos Um Codigo de Verificação.</p>
    </div>

    <form class="user" name="login" id="login" action="{{ route('welcome.forget') }}" method="POST">
        @csrf
        <input type="hidden" name="forget" value="open">
        <div class="mb-3">
            <label for="password" class="form-label">Seu Email Corporativo</label>
            <input name="email" class="form-control" type="text" required="" id="password" placeholder="Coloque O Seu Email Corporativo">
        </div>

        <div class="mb-0 text-center">
            <button class="btn btn-primary" type="submit">Enviar</button>
        </div>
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
    <script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('login').addEventListener('submit', function (event) {
        event.preventDefault(); // Prevent form submission to allow custom validation

        var userEmail = document.getElementById('password').value; // Get the entered email
        var colaboradoresEmails = <?php echo json_encode($colaboradores->pluck('email')->toArray()); ?>;


        // Check if entered email is in the list of colaboradores' emails
        if (colaboradoresEmails.includes(userEmail)) {
            // If email is found, proceed with form submission
            this.submit();
        } else {
            // If email is not found, display an error message
            alert('This email is not in our database records');
        }
    });
});
</script>
    <script src="{{ asset('assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    
</body>
</html>
<!-- ... (your existing HTML code) ... -->



<!-- ... (your existing HTML code) ... -->
