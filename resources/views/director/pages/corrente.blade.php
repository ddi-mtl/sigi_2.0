@extends('director.layouts.director')
@section('content')
<!-- Start Content-->
<div class="container-fluid">

    <div class="row">
        <div class="col-xxl-12">
            <!-- start page title -->
            <div class="page-title-box">
                <div class="page-title-right">
                    <div class="app-search">
                        <form>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search...">
                                <span class="mdi mdi-magnify search-icon"></span>
                                <button class="input-group-text btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ request('ano', $anoAtual ?? date('Y')) }}
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    @foreach($anos as $ano)
                                    <a class="dropdown-item" href="{{ route('director_colaboradores', ['ano' => $ano->ano]) }}">{{ $ano->ano }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <h4 class="page-title">Tarefas dos Colaboradores</h4>
            </div>
            <!-- end page title -->
            <div class="row">





                @foreach ($meus as $meu)

                @if ($meu->colaborador != Auth::user()->id)

                @foreach ($colaboradores as $colaborador)

                @if ($colaborador->id == $meu->colaborador)
                <div class="col-xxl-6">
                    <!-- upcoming tasks -->
                    <div class="mt-4">

                        <h5 class="m-0 pb-2">
                            <a class="text-dark" data-bs-toggle="collapse" href="#tarefa{{ $colaborador->id }}" role="button" aria-expanded="false" aria-controls="upcomingTass">
                                <i class='uil uil-angle-down font-18'></i>{{ $colaborador->name }} <span class="text-muted">({{ $tarefas->where('colaborador','=',$colaborador->id)->count() }})</span>
                            </a>
                        </h5>



                        <div class="collapse show" id="tarefa{{ $colaborador->id }}">
                            <div class="card mb-0">
                                <div class="card-body">
                                    <table class="table table-centered mb-0">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Objectivo</th>
                                                <th>Tarefas</th>
                                                <th>status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($objectos->where('colaborador','=',$colaborador->id)->count() > 0)

                                            @foreach ($objectos as $objecto)

                                            @if ($objecto->colaborador == $colaborador->id)


                                            <tr>
                                                <td>
                                                    @foreach($objectivos as $objectivo)

                                                    @if($objectivo->id == $objecto->objectivo && $objecto->colaborador == $colaborador->id)
                                                    @include('director.modals.info_detail')


                                                    <a class="text-secondary" href="#" data-bs-toggle="modal" data-bs-target="#info_detail{{ $objecto->id}}">{{ $objectivo->objectivo }}</a>
                                                    @endif

                                                    @endforeach




                                                </td> <!-- end col -->

                                                <td>


                                                    {{$tarefas->where('colaborador','=',$colaborador->id)->where('objectivo','=',$objecto->objectivo)->count()}}

                                                </td>
                                                <td>{{$objecto->nota}}%</td>





                                            </tr>

                                            @endif

                                            @endforeach

                                            @else


                                            <p class="text-danger"> Sem Objectivos definidos!</p>

                                            @endif
                                        </tbody>
                                    </table>



                                    <!-- task -->

                                    <!-- end task -->


                                    <!-- end task -->
                                </div> <!-- end card-body-->
                            </div> <!-- end card -->
                        </div> <!-- end collapse-->
                    </div>
                    <!-- end upcoming tasks -->
                </div>
                @endif

                @endforeach



                @endif


                @endforeach

            </div>

        </div> <!-- end col -->


    </div>
    <!-- end row-->

</div> <!-- container -->


@endsection