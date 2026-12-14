@php
use Carbon\Carbon;
@endphp
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>Multitel | SAD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description">
    <meta content="Coderthemes" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset ('assets/images/multitell.JPG') }}">

    <!-- App css -->
    <link href=" {{ asset ('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset ('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="light-style">
    <link href="{{ asset ('assets/css/app-dark.min.css') }}" rel="stylesheet" type="text/css" id="dark-style">



</head>

<body class="loading" data-layout-config='{"leftSideBarTheme":"dark","layoutBoxed":false, "leftSidebarCondensed":false, "leftSidebarScrollable":false,"darkMode":false, "showRightSidebarOnStart": true}'>
    <!-- Begin page -->
    <div class="wrapper">
        <!-- ========== Left Sidebar Start ========== -->

        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">
                <!-- Topbar Start -->

                <!-- end Topbar -->

                <!-- Start Content-->



                @section('content')
                <div class="container-fluid">
                    @include('modals.add_convidado')

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">SIGI</li>
                                        @foreach($actuals as $actual)
                                        <li class="breadcrumb-item active">
                                            <a href="{{ route('meeting', ['month' => $actual->mes]) }}">Reuniões</a>
                                        </li>
                                        @endforeach
                                    </ol>
                                </div><br>

                                <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
                                    <a href="{{ route('meeting.lista.gerar', ['reuniao' => $reuniao->id]) }}" class="btn btn-secondary btn-sm">Gerar Lista</a>
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#add_convidado" class="btn btn-primary btn-sm">Novo Convidado</a>
                                </div>

                                <h4 class="page-title mt-3">Lista de Reuniões: {{ $reuniao->titulo }}</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Live Search -->
                    <div class="row mb-3">
                        <div class="col-12 col-md-12">
                            <input type="text" id="liveSearch" class="form-control"
                                placeholder="🔍 Pesquisar por nome, email, área ou função..." autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 d-flex align-items-center">
                            <span id="resultadoCount" class="text-muted ms-md-3"></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xxl-12">
                            <div class="mt-2">
                                <h5 class="m-0 pb-2">
                                    <a class="text-dark" data-bs-toggle="collapse" href="#todayTasks" role="button" aria-expanded="true" aria-controls="todayTasks">
                                        <i class='uil uil-angle-down font-18'></i> Lista de Presença
                                    </a>
                                </h5>

                                <div class="collapse show" id="todayTasks">
                                    <div class="card mb-0">
                                        <div class="card-body">

                                            {{-- COLABORADORES / PARTICIPANTES --}}
                                            @foreach ($colaboradores as $colaborador)
                                            @foreach($participantes as $participante)
                                            @if($participante->participante == $colaborador->id)
                                            @if($participante->status != 'presente')
                                            @include('modals.add_assinatura')
                                            @endif

                                            <!-- item participante -->
                                            <div class="row justify-content-sm-between attendee-item py-2 border-bottom"
                                                data-name="{{ strtolower($colaborador->name) }}"
                                                data-email="{{ strtolower($colaborador->email) }}"
                                                data-area="ddi" data-funcao="tecnico">
                                                <div class="col-sm-4 mb-2 mb-sm-0" @if($participante->status != 'presente') data-bs-toggle="modal" data-bs-target="#assinatura{{ $colaborador->id }}" @endif>
                                                    <div class="form-check">
                                                        @if($participante->status == 'presente')
                                                        <input type="checkbox" class="form-check-input" id="task{{ $colaborador->id }}" checked disabled>
                                                        @else
                                                        <input type="checkbox" class="form-check-input" id="task{{ $colaborador->id }}">
                                                        @endif
                                                        <label class="form-check-label" for="task{{ $colaborador->id }}">
                                                            {{ $colaborador->name }}
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-sm-4">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div id="tooltip-container">
                                                            <img src="{{ asset('assets/images/users/' . $colaborador->avatar) }}"
                                                                alt="image" class="avatar-xs rounded-circle me-1"
                                                                data-bs-container="#tooltip-container"
                                                                data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                                title="{{ $colaborador->name }}">
                                                        </div>
                                                        <div class="text-end">
                                                            <ul class="list-inline font-13 mb-1">
                                                                <li class="list-inline-item">
                                                                    <i class="uil uil-schedule font-16 me-1"></i>
                                                                    @foreach($meus as $meu)
                                                                    @if($meu->colaborador == $colaborador->id)
                                                                    @if($meu->funcao == 'tecnico' || $meu->funcao == 'coordenador')
                                                                    @foreach($departamentos as $departamento)
                                                                    @if($meu->departamento == $departamento->id)

                                                                <li class="list-inline-item ms-1">
                                                                    <i class='uil uil-align-alt font-16 me-1'></i> Departamento : {{ $departamento->sigla }}
                                                                </li>
                                                                @endif
                                                                @endforeach

                                                                @endif
                                                                @endforeach

                                                                </li>
                                                                <li class="list-inline-item ms-1">
                                                                    <i class='uil uil-align-alt font-16 me-1'></i> Função : {{ $colaborador->funcao }}
                                                                </li>
                                                            </ul>

                                                            @if($participante->local == 'remoto')
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="attendance{{ $colaborador->id }}" id="remoto{{ $colaborador->id }}" value="remoto" checked disabled>
                                                                <label class="form-check-label" for="remoto{{ $colaborador->id }}">Remoto</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="attendance{{ $colaborador->id }}" id="presencial{{ $colaborador->id }}" value="presencial" disabled>
                                                                <label class="form-check-label" for="presencial{{ $colaborador->id }}">Presencial</label>
                                                            </div>
                                                            @else
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="attendance{{ $colaborador->id }}" id="remoto{{ $colaborador->id }}" value="remoto" disabled>
                                                                <label class="form-check-label" for="remoto{{ $colaborador->id }}">Remoto</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="attendance{{ $colaborador->id }}" id="presencial{{ $colaborador->id }}" value="presencial" checked disabled>
                                                                <label class="form-check-label" for="presencial{{ $colaborador->id }}">Presencial</label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- /item participante -->
                                            @endif
                                            @endforeach
                                            @endforeach

                                        </div><!-- end card-body -->

                                        <div class="card-body pt-0">
                                            {{-- CONVIDADOS --}}
                                            @foreach ($convidados as $convidado)
                                            <div class="row justify-content-sm-between attendee-item py-2 border-bottom"
                                                data-name="{{ strtolower($convidado->nome) }}"
                                                data-email="{{ strtolower($convidado->email ?? '') }}"
                                                data-area="{{ strtolower($convidado->area ?? '') }}"
                                                data-funcao="{{ strtolower($convidado->funcao ?? '') }}">
                                                <div class="col-sm-4 mb-2 mb-sm-0">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="taskGuest{{ $convidado->id }}" checked disabled>
                                                        <label class="form-check-label" for="taskGuest{{ $convidado->id }}">
                                                            {{ $convidado->nome }}
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-sm-4">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div id="tooltip-container">
                                                            <img src="{{ asset('assets/images/users/guestp.png') }}" alt="image"
                                                                class="avatar-xs rounded-circle me-1"
                                                                data-bs-container="#tooltip-container"
                                                                data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                                title="{{ $convidado->nome }}">
                                                        </div>
                                                        <div class="text-end">
                                                            <ul class="list-inline font-13 mb-1">
                                                                <li class="list-inline-item">
                                                                    <i class='uil uil-schedule font-16 me-1'></i> Área : {{ $convidado->area }}
                                                                </li>
                                                                <li class="list-inline-item ms-1">
                                                                    <i class='uil uil-align-alt font-16 me-1'></i> Função: {{ $convidado->funcao }}
                                                                </li>
                                                            </ul>

                                                            @if($convidado->local == 'remoto')
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="attendanceGuest{{ $convidado->id }}" id="remotoGuest{{ $convidado->id }}" value="remoto" checked disabled>
                                                                <label class="form-check-label" for="remotoGuest{{ $convidado->id }}">Remoto</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="attendanceGuest{{ $convidado->id }}" id="presencialGuest{{ $convidado->id }}" value="presencial" disabled>
                                                                <label class="form-check-label" for="presencialGuest{{ $convidado->id }}">Presencial</label>
                                                            </div>
                                                            @else
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="attendanceGuest{{ $convidado->id }}" id="remotoGuest{{ $convidado->id }}" value="remoto" disabled>
                                                                <label class="form-check-label" for="remotoGuest{{ $convidado->id }}">Remoto</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="attendanceGuest{{ $convidado->id }}" id="presencialGuest{{ $convidado->id }}" value="presencial" checked disabled>
                                                                <label class="form-check-label" for="presencialGuest{{ $convidado->id }}">Presencial</label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div><!-- end card-body convidados -->

                                    </div><!-- end card -->


                                </div><!-- end collapse -->
                            </div>
                        </div>
                    </div>

                </div>


                {{-- Live Search Script (igual ao step 3, com normalização de acentos) --}}
                <script>
                    (function() {
                        const input = document.getElementById('liveSearch');
                        const items = Array.from(document.querySelectorAll('.attendee-item'));
                        const resultSpan = document.getElementById('resultadoCount');

                        // remove acentos e coloca em minúsculas
                        const normalize = (str) => (str || '')
                            .toString()
                            .normalize('NFD')
                            .replace(/[\u0300-\u036f]/g, '')
                            .toLowerCase();

                        function applyFilter() {
                            const q = normalize(input.value);
                            let visible = 0;

                            items.forEach(item => {
                                const haystack = [
                                    item.dataset.name,
                                    item.dataset.email,
                                    item.dataset.area,
                                    item.dataset.funcao
                                ].map(normalize).join(' ');

                                const show = haystack.includes(q);
                                item.style.display = show ? '' : 'none';
                                if (show) visible++;
                            });

                            if (resultSpan) {
                                resultSpan.textContent = `Mostrando ${visible} de ${items.length}`;
                            }
                        }

                        if (input) {
                            input.addEventListener('input', applyFilter);
                        }
                        // inicializa contador
                        applyFilter();
                    })();
                </script>

                <!-- container -->

            </div> <!-- content -->

            <!-- Footer Start -->


            <!-- end Footer -->

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->



    <!-- bundle -->
    <script src="{{ asset ('assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset ('assets/js/app.min.js') }}"></script>

    <!-- third party js -->
    <script src="{{ asset ('assets/js/vendor/Chart.bundle.min.js') }}"></script>
    <!-- third party js ends -->

    <!-- demo app -->
    <script src="{{ asset ('assets/js/pages/demo.dashboard-projects.js') }}"></script>

    <!-- end demo js-->

    <!-- third party js -->

    <script src="{{ asset ('assets/js/vendor/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset ('assets/js/vendor/dataTables.bootstrap5.js') }}"></script>
    <script src="{{ asset ('assets/js/vendor/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset ('assets/js/vendor/responsive.bootstrap5.min.js') }}"></script>

    <!-- third party js ends -->
    <script src="{{ asset ('assets/js/pages/demo.products.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <!-- third party js -->


    <script src="{{asset ('assets/js/vendor/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/buttons.bootstrap5.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/buttons.html5.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/buttons.flash.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/buttons.print.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/dataTables.keyTable.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/dataTables.select.min.js')}}"></script>
    <!-- third party js ends -->


</body>

</html>