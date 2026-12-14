@php
    use Carbon\Carbon;
@endphp

@extends('supervisor.layouts.supervisor')
@section('content')
  

 <!-- Start Content-->
 <div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Hyper</a></li>
                        <li class="breadcrumb-item active">Avaliações</li>
                    </ol>
                </div>
                <h4 class="page-title">Avaliação Pendente</h4>
            </div>
        </div>
    </div> 
    <!-- end page title --> 

    <div class="row">
        <div class="col-xl-4 col-lg-5">
            <div class="card text-center">
                <div class="card-body">
                    
                    <img  src="{{asset('assets/images/users/' .$colaborador->avatar)}}" class="rounded-circle avatar-lg img-thumbnail" alt="profile-image">

                    <h4 class="mb-0 mt-2">{{ $colaborador->name }}</h4>
                    <p class="text-muted font-14">{{ $colaborador->funcao }}</p>
                   


                   
                </div> <!-- end card-body -->
            </div> <!-- end card -->

           

        </div> <!-- end col-->

        <div class="col-xl-8 col-lg-7">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
                       
                        <li class="nav-item">
                            <a href="#timeline" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0 active">
                               Avaliação Pendente
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#task" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
                               Tarefas
                            </a>
                        </li>
                       
                    </ul>
                    <div class="tab-content">
                        
                        <!-- end about me section content -->

                        <div class="tab-pane show active" id="timeline">

                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('update_resolve') }}" enctype="multipart/form-data"> 
                                @csrf
                                <input type="hidden" name="colaborador" value="{{ $colaborador->id }}">
                                <input type="hidden" name="trimestre" value="{{ $trimestre->id }}">
                                <h5 class="mb-4 text-uppercase"><i class="mdi mdi-account-circle me-1"></i> Informação Pessoal</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="firstname" class="form-label">Média obj. Operacionais</label>
                                            <input type="text" class="form-control" id="firstname" placeholder="" value="{{ $nota}}" name="operacionais">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="lastname" class="form-label">Média Asp. Comportamentais</label>
                                            <input type="text" class="form-control" id="lastname" value="" name="comportamentais" required="">
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row -->
                                <div class="row">
                                    
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="lastname" class="form-label">Justificação Porque efectua a avaliação deste Técnico</label>
                                            <textarea type="text" class="form-control" id="lastname" value="" name="obs" required="" placeholder="Observacao" cols="30" rows="5" style="resize: none"></textarea>
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row -->

                              

                              
								
                                
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary mt-2"><i class="mdi mdi-content-save"></i> Actualizar</button>
                                </div>
                            </form>
                        </div>
                        <!-- end timeline content-->
                        <div class="tab-pane show" id="task">

                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('update_info') }}" enctype="multipart/form-data"> 
                                @csrf
                                <h5 class="mb-4 text-uppercase"><i class="mdi mdi-account-circle me-1"></i> Informação Pessoal</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="firstname" class="form-label">Nome</label>
                                            <input type="text" class="form-control" id="firstname" placeholder="" value="{{ $colaborador->name }}" name="name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="lastname" class="form-label">emailsdasd</label>
                                            <input type="email" class="form-control" id="lastname" placeholder="Enter last name" value="{{ $colaborador->email }}" name="email">
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row -->

                              
								
                                
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success mt-2"><i class="mdi mdi-content-save"></i> Actualizar</button>
                                </div>
                            </form>
                        </div>

                      
                        <!-- end settings content-->

                    </div> <!-- end tab-content -->
                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div> <!-- end col -->
    </div>
    <!-- end row-->

</div>
<!-- container -->
@endsection

