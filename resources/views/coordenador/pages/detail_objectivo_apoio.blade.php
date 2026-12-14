@extends('coordenador.layouts.coordenador')
@section('content')
 <!-- Start Content-->
 @foreach ($objectivos as $objectivo)
 <div class="container-fluid">
   
        

                        
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Detalhes do Objectivo</li>
                    </ol>
                </div>
                <h4 class="page-title">Detalhes do Objectivo</h4>
            </div>
        </div>
    </div>     
    <!-- end page title --> 

    <div class="row">
        <div class="col-12">
            <!-- project card -->
            <div class="card d-block">
                <div class="card-body">
                    <div class="dropdown card-widgets">
                        <a href="#" class="dropdown-toggle arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class='uil uil-ellipsis-h'></i>
                        </a>
                        
                    </div> <!-- end dropdown-->
                    
                   
                    
                    <div class="clearfix"></div>

                    <h3 class="mt-3">{{ $objectivo->objectivo }}</h3>

                    <div class="row">
                        <div class="col-6">
                            <!-- assignee -->
                            <p class="mt-2 mb-1 text-muted fw-bold font-12 text-uppercase">Departamento</p>
                            <div class="d-flex">
                               
                                <div>
                                    <h5 class="mt-1 font-14">
                                       @if ($objectivo->departamento == 0)

                                       Todos Departamentos da Direção
                                       @else

                                       @foreach ($departamentos as $departamento)

                                       @if ($departamento->id == $objectivo->departamento)

                                       {{ $departamento->departamento }}
                                           
                                       @endif
                                           
                                       @endforeach
                                           
                                       @endif
                                    </h5>
                                </div>
                            </div>
                            <!-- end assignee -->
                        </div> <!-- end col -->

                        <div class="col-6">
                            <!-- start due date -->
                            <p class="mt-2 mb-1 text-muted fw-bold font-12 text-uppercase">Data de criação</p>
                            <div class="d-flex">
                                <i class='uil uil-schedule font-18 text-success me-1'></i>
                                <div>
                                    <h5 class="mt-1 font-14">
                                       {{ $objectivo->created_at }}
                                    </h5>
                                </div>
                            </div>
                            <!-- end due date -->
                        </div> <!-- end col -->
                    </div> <!-- end row -->


                    <h5 class="mt-3">Overview:</h5>

                    <p class="text-muted mb-4">
                        Resumo breve sobre as metas,indice de desempenho deste objectivo
                    </p>

                    <!-- start sub tasks/checklists -->
                    <h5 class="mt-4 mb-2 font-16">Selecionar colaboradores para o Objectivo</h5>
                    <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('grep_colaborador_ap') }}"> 
                        @csrf

                   <input type="hidden" name="objectivo" value="{{ $objectivo->id }}">
                   <div class="form-check mt-1">
                                    <input name="colaboradores[]" type="checkbox" class="form-check-input" id="checklist1" value="{{ Auth::user()->id }}">
                            <label class="form-check-label strikethrough" for="checklist1">
                                    {{ Auth::user()->name }}
                                </label>
                            </div>
                  <hr>
                    @foreach ($meus as $meu)

                    @if ($objectivo->departamento == 0)

                    @if ($meu->direccao == $objectivo->direccao)

                    
                    
                            @foreach ($colaboradores as $colaborador)

                            @if ($colaborador->id == $meu->colaborador)

                            @if ($colaborador->id == Auth::user()->id)
                                @else
                                @if ($objectos->where('objectivo','=',$objectivo->id)->where('colaborador','=',$colaborador->id)->count() > 0)
                                    
                                @else

                                <div class="form-check mt-1">
                                    <input name="colaboradores[]" type="checkbox" class="form-check-input" id="checklist1" value="{{ $colaborador->id }}">
                            <label class="form-check-label strikethrough" for="checklist1">
                                    {{ $colaborador->name }}
                                </label>
                            </div>
                                    
                                @endif
                            @endif

                            
                                
                            @endif
                                
                            @endforeach
                           
                        
                        
                    @endif
                        
                    @else

                    @if ($meu->departamento == $objectivo->departamento)

                   
                        
                            @foreach ($colaboradores as $colaborador)

                            @if ($colaborador->id == $meu->colaborador)

                            @if ($colaborador->id == Auth::user()->id)
                                @else
                               
                                @if ($objectos->where('objectivo','=',$objectivo->id)->where('colaborador','=',$colaborador->id)->count() > 0)
                                    
                                @else

                                <div class="form-check mt-1">
                                    <input name="colaboradores[]" type="checkbox" class="form-check-input" id="checklist1" value="{{ $colaborador->id }}">
                            <label class="form-check-label strikethrough" for="checklist1">
                                    {{ $colaborador->name }}
                                </label>
                            </div>
                                    
                                @endif
                                
                            @endif

                            
                                
                            @endif
                                
                            @endforeach
                           
                       
                   
                        
                    @endif
                        
                    @endif
                        
                    @endforeach
                    <hr>
<h6>Outros colaboradores especiais</h6>
@php
    $extraUsers = \App\Models\User::whereIn('email', ['edna.dias@multitel.co.ao', 'afonso.vita@multitel.co.ao'])->get();
@endphp

@foreach ($extraUsers as $extra)
    @if ($extra->id != Auth::user()->id)
        @if ($objectos->where('objectivo', $objectivo->id)->where('colaborador', $extra->id)->count() == 0)
            <div class="form-check mt-1">
                <input name="colaboradores[]" type="checkbox" class="form-check-input" id="checklist_extra_{{ $extra->id }}" value="{{ $extra->id }}">
                <label class="form-check-label strikethrough" for="checklist_extra_{{ $extra->id }}">
                    {{ $extra->name }}
                </label>
            </div>
        @endif
    @endif
@endforeach

                    <button type="submit" class="btn btn-primary btn-sm">actualizar</button>
                </form>
                    
                    
                    
                    
                    <!-- end sub tasks/checklists -->

                </div> <!-- end card-body-->
                
            </div> <!-- end card-->

            <div class="card">
                <div class="card-header">
                    <h4 class="my-1">Colaboradores executando este objectivo ({{ $objectos->count() }})</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach ($objectos as $objecto)

                        @foreach ($colaboradores as $colaborador)

                        @if ($objecto->colaborador == $colaborador->id)
                        @include('coordenador.modals.info_detail_apoio') 

                        <div class="col-4">

                            <div class="d-flex mt-3">
                                <img class="me-2 rounded-circle" src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="Generic placeholder image" height="32">

                               
                                <div class="w-100">
                                    <h5 class="mt-0"><a class="text-secondary" href="#" data-bs-toggle="modal" data-bs-target="#info_detail_apoio{{ $objecto->id}}">{{ $colaborador->name }}</a> </h5>
                                    {{ $tarefas->where('colaborador','=',$colaborador->id)->count() }} tarefas.
        
                                    <br>
                                    <a href="javascript: void(0);" class="text-muted font-13 d-inline-block mt-2"><i class="mdi mdi-reply"></i> <i>
                                    @foreach ($meus as $meu)

                                    @if ($meu->colaborador == $colaborador->id)

                                    
                                    @foreach ($departamentos as $departamento)

                                    @if ($departamento->id == $meu->departamento)
                                    {{ $departamento->sigla }}
                                    @endif
                                        
                                    @endforeach
                                        
                                    @endif
                                        
                                    @endforeach    
                                    </i></a>
                                </div>
                            </div>

                        </div>
                            
                        @endif
                            
                        @endforeach
                            
                        @endforeach
                   
                </div>
                   

                    <div class="text-center mt-2">
                        <a href="javascript:void(0);" class="text-primary"><i class="mdi mdi-spin mdi-loading me-1"></i> Ver mais.. </a>
                    </div>

                    
                </div> <!-- end card-body-->
            </div>
            <!-- end card-->
        </div> <!-- end col -->

       
    </div>
    <!-- end row -->
    
</div> <!-- container -->
@endforeach
@endsection

