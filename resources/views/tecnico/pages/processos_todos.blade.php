@extends('tecnico.layouts.tecnico')
@section('content')
@include('modals.processo')
<!-- Start Content-->
<div class="container-fluid">
    <!-- Start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item active">Processos</li>
                    </ol>
                </div>
                <h4 class="page-title">Processos</h4>
            </div>
        </div>
    </div>
    <!-- End page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <div class="col-sm-4">
                <div class="app-search dropdown d-none d-lg-block">
                <form action="{{ route('processos.todos.procurados') }}" method="POST">
                @csrf
    <div class="input-group">
        <input type="text" class="form-control dropdown-toggle" name="processo" placeholder="Procurar Processo..." id="top-search">
        <span class="mdi mdi-magnify search-icon"></span>
        <button class="input-group-text btn-primary" type="submit">Procurar</button>
    </div>
</form>

      <br>

     
  </div>
                 </div>


              
             
              @if( $processos->count() ==  $procurados->count())
              @else
              <h1>({{$procurados->count()}}) Resultados encontrados</h1>
              @endif
                 
                
                    
                    <ul class="nav nav-tabs nav-bordered mb-3">
                        @foreach($direccaos as $direccao)
                        @foreach($meu as $m)
                        <li class="nav-item">
                            @if($m->direccao == $direccao->id)
                            <a href="#navbar-example-{{$direccao->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                Processos da {{$direccao->sigla}}
                            </a>
                            @else
                            <a href="#navbar-example-{{$direccao->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                Processos da {{$direccao->sigla}}
                            </a>
                            @endif
                        </li>
                        @endforeach
                        @endforeach
                       
                    </ul>

                    <div class="tab-content">
                        @foreach($direccaos as $direccao)
                        
                        @foreach($meu as $m)
                        @if($m->direccao == $direccao->id)
                      
                        <div class="tab-pane show active" id="navbar-example-{{$direccao->id}}">
                            @else
                            <div class="tab-pane" id="navbar-example-{{$direccao->id}}">
                        @endif
                        
                        @endforeach
                            <!-- Your preview content here -->
                            <div class="row">
                                @foreach($processos as $processo)
                               
                                @if($processo->progress == 100 && $processo->direccao == $direccao->id)
                                <div class="col-md-4 col-xxl-3">
                                <!-- project card -->
                                <div class="card d-block">
                                    <!-- project-thumbnail -->
                                     <img class="card-img-top" src="{{ asset ('assets/images/projects/processo_p.png') }}" alt="processos">
                                    <div class="card-img-overlay text-end">
                                    
                                    <a href="#" class="btn btn-primary btn-sm">publicado</a>

            
                                   
									
                                    </div>

                                    <div class="card-body position-relative">
                                        <!-- project title-->
                                        <h4 class="mt-0 text-center">
                                            <a href="{{ route('anexo.preview', ['filename' => $processo->anexo]) }}" target="_blank" class="text-title">{{$processo->titulo}}</a>
   
                                        </h4>

                                        <!-- project detail-->
                                        <p class="mb-3">
                                           
                                            <span class="pe-2 text-nowrap">
                                                <i class="mdi mdi-account-details"></i>
                                                <b>Elaborado Por:</b>
                                                @if($processo->elaboracao == 'null')
                                                <span class="text-warning">Sem Visto</span>
                                                @else
                                                @foreach($colaboradores as $colaborador)
                                                @if($colaborador->id == $processo->elaboracao)
                                                <span class="text-primary">{{$colaborador->name}}</span>
                                                @endif
                                                @endforeach
                                                @endif
                                            </span>
                                            <span class="pe-2 text-nowrap">
                                                <i class="mdi mdi-eye-circle"></i>
                                                <b>Verificado por:</b>
                                                @if($processo->verificacao == 'null')
                                                <span class="text-warning">Sem Verificação</span>
                                                @else
                                                @foreach($colaboradores as $colaborador)
                                                @if($colaborador->id == $processo->verificacao)
                                                <span class="text-primary">{{$colaborador->name}}</span>
                                                @endif
                                                @endforeach
                                                @endif
                                                
                                               
                                            </span>
                                            <span class="pe-2 text-nowrap">
                                                <i class="mdi mdi-check-circle"></i>
                                                <b>Aprovado por:</b>
                                                @if($processo->aprovacao == 'CEO' || $processo->aprovacao == 'CTO')
                                                 <span class="text-warning">Sem Aprovação</span>
                                                @else
                                                @foreach($colaboradores as $colaborador)
                                                @if($colaborador->id == $processo->aprovacao)
                                                <span class="text-primary">{{$colaborador->name}}</span>
                                                @endif
                                                @endforeach
                                                @endif
                                            </span>
                                           
                                        </p>
                                       
                                        
                                    </div> <!-- end card-body-->
                                </div> <!-- end card-->
                            </div> <!-- end col -->
							@endif
                                @endforeach
                            </div>
                        <!-- end row-->
                        
                        </div>
                        
                        @endforeach
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection	
