@php
use Carbon\Carbon; 
@endphp
@extends('director.layouts.director')

@section('content')
                   <!-- Start Content-->
                    <div class="container-fluid">
                        
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                                            <li class="breadcrumb-item active">MÉRITOS</li>
                                        </ol>
                                    </div>
                                    <h4 class="page-title">Méritos de Compras (CTO)</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 

                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Méritos</h4>
                                        <p class="text-muted font-14 mb-3">
                                        Solicitações de compras do ano corrente.
                                        </p>
                        
                                        <ul class="nav nav-tabs nav-bordered mb-3">
                                            <li class="nav-item">
                                                <a href="#vertical-left-tabs-preview" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                                    Méritos
                                                </a>
                                            </li>
                                           
                                        </ul> <!-- end nav-->
                                        <div class="tab-content">
                                            <div class="tab-pane show active" id="vertical-left-tabs-preview">
                                                <div class="row">
                                                    <div class="col-3">
                                                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                                            <a class="nav-link" id="v-pills-home-tab" data-bs-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="false">
                                                                <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                                                <span class="d-none d-md-block">Aprovados ({{$peticaos->where('progress','>',50)->count()}})</span>
                                                            </a>
                                                            <a class="nav-link active show" id="v-pills-profile-tab" data-bs-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="true">
                                                                <i class="mdi mdi-account-circle d-md-none d-block"></i>
                                                                <span class="d-none d-md-block">Pendentes ({{$peticaos->where('progress',50)->count()}})</span>
                                                            </a>
                                                            <a class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill" href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" aria-selected="false">
                                                                <i class="mdi mdi-settings-outline d-md-none d-block"></i>
                                                                <span class="d-none d-md-block">Rejeitados ({{$peticaos->where('progress','=',0)->count()}})</span>
                                                            </a>
                                                        </div>
                                                    </div> <!-- end col-->
        
                                                    <div class="col-9">
                                                        <div class="tab-content" id="v-pills-tabContent">
														  <div class="d-flex justify-content-between align-items-center">
                                                <div class="app-search">
                                                   
                                                </div>
                                                <div>
													 <div class="btn-group">
                                                <button type="button" class="btn btn-secondary dropdown-toggle arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                                    {{$actual->mes}}
                                                    <i class="mdi mdi-chevron-down"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <span class="dropdown-header">Selecionar Mês :</span>
                                                    @foreach($meses as $mes)
                                                    <a class="dropdown-item" href="{{ route('director.meritos', ['month' => $mes->mes]) }}">{{$mes->mes}}</a>
                                                  
                                                    @endforeach
                                                    
                                                </div>
                                            </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
    <div class="d-flex justify-content-between align-items-center">
        <div class="app-search">
            <form>
                <div class="mb-2 position-relative">
                    <input type="text" class="form-control" placeholder="Palavras Chaves Merito">
                    <span class="mdi mdi-magnify search-icon"></span>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-3">
        <h5 class="mb-2">Meritos Aprovados de {{$actual->mes}} 
            @if($peticaos->count() > 0)
                {{ number_format(100 * $peticaos->where('progress','>', 50)->count() / $peticaos->count(), 1) }}%

            @else
                (0%)
            @endif
        </h5>
       
        <div class="row">
												 <div class="col-12">
													<div class="form-check">
														<input type="radio" class="form-check-input" name="merito" value="nao_pago" checked>Todos (30)
													</div>
												 </div>
												 <div class="col-12">
													<div class="form-check">
														<input type="radio" class="form-check-input" name="merito" value="pago">Pagos (20)
													</div>
												 </div>
												  <div class="col-12">
													<div class="form-check">
														<input type="radio" class="form-check-input" name="merito" value="todos">Não Pagos (10)
													</div>
												 </div>
												</div>
    
                                            
                                              <div class="row">
                                                    @foreach($peticaos as $peticao)
                                                    @if($peticao->progress > 50)
                                                    @include('modals.requisicao_status')
                                                    @include('modals.requisicao_faturas')
                                                    <div class="col-4">
                                                        <div class="card m-1 shadow-none border">
                                                            <div class="p-2">
                                                                <div class="row align-items-center">
                                                                    <div class="col-auto">
                                                                    <div class="avatar-sm">
                                                                       
                                                                       <span class="avatar-title bg-light text-secondary rounded">
                                                                       <a href="{{ asset('assets/images/users/' . $peticao->peticao) }}" target="_blank">
                                                                           <i class="mdi mdi-file-pdf-outline font-18" style="cursor:pointer"></i>
                                                                           </a>|
                                                                           <i class="mdi mdi-file-pdf-outline font-18" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#requisicao_faturas{{$peticao->id}}"></i>
                                                                       </span>
                                                                   
                                                                  

                                                                   </div>
                                                                    </div>
                                                                    <div class="col ps-0">
                                                                        <a href="javascript:void(0);" class="text-muted fw-bold">{{$peticao->descricao}}</a>
                                                                         <div class="dropdown float-end">
                                                                            <a href="#" data-bs-toggle="modal" data-bs-target="#requisicao_status{{$peticao->id}}">
                                                                                <i class="mdi mdi-information" style="font-size: 1.5em;"></i>
                                                                            </a>

                                                                        </div>
                                                               
                                                                        <p class="mb-0 font-13 dropdown-toggle arrow-none" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                            @foreach($colaboradores as $colaborador)
                                                @if($colaborador->id == $peticao->solicitante)
                                                    <?php
                                                        $names = explode(' ', $colaborador->name);
                                                        $firstName = $names[0];
                                                        $lastName = end($names);
                                                        $formattedName = $firstName . ' ' . $lastName;
                                                    ?>
                                                    {{ $formattedName }}
                                                @endif
                                            @endforeach
                                        </p>
                                                                       
                                                                    </div>
                                                                </div> <!-- end row -->
                                                            </div> <!-- end .p-2-->
                                                        </div> <!-- end col -->
                                                    </div> <!-- end col-->
                                                    @endif
                                                   
                                                    @endforeach
												
													 
                                                </div> <!-- end row-->
       
    </div> <!-- end .mt-3-->
</div>


                                                            <div class="tab-pane fade active show" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                                           
                                                          
                                            <div class="mt-3">
                                                <h5 class="mb-2">Requisições Pendentes de {{$actual->mes}} 
                                                    @if($peticaos->count() > 0)
                                                    {{ number_format(100 * $peticaos->where('progress', 50)->count() / $peticaos->count(), 1) }}%

                                                    @else
                                                    (0%)
                                                    @endif
                                                
                                            </h5>
												
    
                                                <div class="row">
                                                    @foreach($peticaos as $peticao)
                                                    @if($peticao->progress == 50)
                                                    @include('modals.requisicao_faturas')
                                                    <div class="col-4">
                                                        <div class="card m-1 shadow-none border">
                                                            <div class="p-2">
                                                                <div class="row align-items-center">
                                                                    <div class="col-auto">
                                                                    <div class="avatar-sm">
                                                                       
                                                                       <span class="avatar-title bg-light text-secondary rounded">
                                                                       <a href="{{ asset('assets/images/users/' . $peticao->peticao) }}" target="_blank">
                                                                           <i class="mdi mdi-file-pdf-outline font-18" style="cursor:pointer"></i>
                                                                           </a>|
                                                                           <i class="mdi mdi-file-pdf-outline font-18" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#requisicao_faturas{{$peticao->id}}"></i>
                                                                       </span>
                                                                   
                                                                  

                                                                   </div>
                                                                    </div>
                                                                    <div class="col ps-0">
                                                                        <a href="javascript:void(0);" class="text-muted fw-bold">{{$peticao->descricao}}</a>
                                                                         <div class="dropdown float-end">
                                            <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="mdi mdi-dots-vertical"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                 <!-- item-->
                                                 <form method="POST" class="needs-validation" name="event-form" id="multiStepForm" novalidate="" action="{{ route('pelorio.action.requisicao') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                                                    @csrf
                                                    <!-- Step 2: Produto Informações -->
                                                    <input type="hidden" name="peticao" value="{{$peticao->id}}">
                                                    <input type="hidden" name="opt" value="aprovar">
                                                    <button class="btn btn-link"><i class="mdi mdi-deletet text-primary" style="cursor:pointer"> Aprovar</i></button>
                                                </form>
                                                <!-- item-->
                                                <form method="POST" class="needs-validation" name="event-form" id="multiStepForm" novalidate="" action="{{ route('pelorio.action.requisicao') }}" enctype="multipart/form-data" onsubmit="return validateForm()">
                                                    @csrf
                                                    <!-- Step 2: Produto Informações -->
                                                    <input type="hidden" name="peticao" value="{{$peticao->id}}">
                                                    <input type="hidden" name="opt" value="rejeitar">
                                                    <button class="btn btn-link"><i class="mdi mdi-deletet text-danger" style="cursor:pointer"> Rejeitar</i></button>
                                                </form>
                                             </div>
                                        </div>
                                                               
                                                <p class="mb-0 font-13 dropdown-toggle arrow-none" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                              
                                                @foreach($colaboradores as $colaborador)
                                                    @if($colaborador->id == $peticao->solicitante)
                                                        <?php
                                                            $names = explode(' ', $colaborador->name);
                                                            $firstName = $names[0];
                                                            $lastName = end($names);
                                                            $formattedName = $firstName . ' ' . $lastName;
                                                        ?>
                                                        {{ $formattedName }}
                                                    @endif
                                                @endforeach

                                                </p>
                                               
                                            
                                              
                                           
                                                                       
                                                                    </div>
                                                                </div> <!-- end row -->
                                                            </div> <!-- end .p-2-->
                                                        </div> <!-- end col -->
                                                    </div> <!-- end col-->
                                                    @endif
                                                   
                                                    @endforeach
												
													 
                                                </div> <!-- end row-->
                                            </div> <!-- end .mt-3-->
                                                            </div>
                                                            <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="app-search">
                                                    <form>
                                                        <div class="mb-2 position-relative">
                                                            <input type="text" class="form-control" placeholder="Palavras Chaves Merito">
                                                            <span class="mdi mdi-magnify search-icon"></span>
                                                        </div>
                                                    </form>
                                                </div>
                                               
                                            </div>
    
                                            <div class="mt-3">
                                                <h5 class="mb-2">Meritos Rejeitados de {{$actual->mes}}
                                                @if($peticaos->count() > 0)
                                                {{ number_format(100 * $peticaos->where('progress', 0)->count() / $peticaos->count(), 1) }}%
@else
                                                    (0%)
                                                    @endif
                                                </h5>
												
    
                                            
                                              <div class="row">
                                                    @foreach($peticaos as $peticao)
                                                    @if($peticao->progress == 0)
                                                    @include('modals.requisicao_status_off')
                                                    @include('modals.requisicao_faturas')
                                                    <div class="col-4">
                                                        <div class="card m-1 shadow-none border">
                                                            <div class="p-2">
                                                                <div class="row align-items-center">
                                                                    <div class="col-auto">
                                                                    <div class="avatar-sm">
                                                                       
                                                                       <span class="avatar-title bg-light text-secondary rounded">
                                                                       <a href="{{ asset('assets/images/users/' . $peticao->peticao) }}" target="_blank">
                                                                           <i class="mdi mdi-file-pdf-outline font-18" style="cursor:pointer"></i>
                                                                           </a>|
                                                                           <i class="mdi mdi-file-pdf-outline font-18" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#requisicao_faturas{{$peticao->id}}"></i>
                                                                       </span>
                                                                   
                                                                  

                                                                   </div>
                                                                    </div>
                                                                    <div class="col ps-0">
                                                                        <a href="javascript:void(0);" class="text-muted fw-bold">{{$peticao->descricao}}</a>
                                                                         <div class="dropdown float-end">
                                                                            <a href="#" data-bs-toggle="modal" data-bs-target="#requisicao_status_off{{$peticao->id}}">
                                                                                <i class="mdi mdi-information" style="font-size: 1.5em;"></i>
                                                                            </a>

                                                                        </div>
                                                               
                                                                        <p class="mb-0 font-13 dropdown-toggle arrow-none" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                              
                                              @foreach($colaboradores as $colaborador)
                                                  @if($colaborador->id == $peticao->solicitante)
                                                      <?php
                                                          $names = explode(' ', $colaborador->name);
                                                          $firstName = $names[0];
                                                          $lastName = end($names);
                                                          $formattedName = $firstName . ' ' . $lastName;
                                                      ?>
                                                      {{ $formattedName }}
                                                  @endif
                                              @endforeach

                                              </p>
                                                                       
                                                                    </div>
                                                                </div> <!-- end row -->
                                                            </div> <!-- end .p-2-->
                                                        </div> <!-- end col -->
                                                    </div> <!-- end col-->
                                                    @endif
                                                   
                                                    @endforeach
												
													 
                                                </div> <!-- end row-->
                                            
                                            </div> <!-- end .mt-3-->
                                                            </div>
                                                        </div> <!-- end tab-content-->
                                                    </div> <!-- end col-->
                                                </div>
                                                <!-- end row-->                                            
                                            </div> <!-- end preview-->
                                        </div> <!-- end tab-content-->
                                    </div> <!-- end card-body -->
                                </div> <!-- end card-->
                            </div> <!-- end col -->
                        
                        </div>
                        <!-- end row -->

                    </div> <!-- container -->
@endsection