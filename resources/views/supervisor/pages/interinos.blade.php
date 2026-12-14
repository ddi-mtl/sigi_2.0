@extends('supervisor.layouts.supervisor')
@section('content')
<!-- Start Content-->
<div class="container-fluid">
    <!-- Start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Interinar</li>
                    </ol>
                </div>
                <h4 class="page-title">Interinar Funções</h4>
            </div>
        </div>
    </div>

    <!-- End page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        @foreach($direccaos as $direccao)

                        <li class="nav-item">
                            @if($direccao->sigla == 'DOT')
                            <a href="#navbar-example-code{{$direccao->id}}" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                            @else
                            <a href="#navbar-example-code{{$direccao->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                            @endif
                           
                               {{$direccao->sigla}}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    
                    <div class="tab-content">
                    @foreach($direccaos as $direccao)
                    @if($direccao->sigla == 'DOT')
                    <div class="tab-pane show active" id="navbar-example-code{{$direccao->id}}">
                    @else
                    <div class="tab-pane" id="navbar-example-code{{$direccao->id}}">
                    @endif      
                    @include('modals.interinar')
<a class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#interinar{{$direccao->id}}">Adicionar Interino</a>
<br><br>
                           <div class="table-responsive-sm">
            <table class="table table-centered mb-0">
            <thead class="table-dark">
                    <tr>
                        <th>Interino</th>
                        <th>Interinado</th>
                        <th>Cargo</th>
                        <th>Total de dias restantes</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($internos as $interno)
                    @if($interno->direccao == $direccao->id)
                    @include('modals.interinar_edit')
                    
                    <tr data-bs-toggle="modal" data-bs-target="#interinar_edit{{$interno->id}}" style="cursor:pointer">
                       
                        @foreach($colaboradores as $colaborador)
                    @if($interno->interino == $colaborador->id)
                    <td>{{$colaborador->name}}</td>
                    @endif
                    @endforeach

                    @foreach($colaboradores as $colaborador)
                    @if($interno->interinado == $colaborador->id)
                    <td>{{$colaborador->name}}</td>
                    @endif
                    @endforeach
                       
                       
                       
                        <td>{{$interno->cargo_interinado}}</td>
                        <td>{{$interno->data_retorno}}</td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
                         
                        </div>
                        @endforeach

                       
                     </div>
                        <!-- end row-->
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection	
