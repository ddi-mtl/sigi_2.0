@php
    use Carbon\Carbon;
@endphp

@extends('chefe.layouts.chefe')
@section('content')
@foreach ($colaboradores as $colaborador)
@if ($colaborador->id == Auth::user()->id)
    

    

 <!-- Start Content-->
 <div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Hyper</a></li>
                        <li class="breadcrumb-item active">Perfil</li>
                    </ol>
                </div>
                <h4 class="page-title">Informações do meu Perfil</h4>
            </div>
        </div>
    </div> 
    @include('tecnico.modals.signature')
    @include('tecnico.modals.agregados') 
      
    <!-- end page title --> 

    <div class="row">
        <div class="col-xl-4 col-lg-5">
            <div class="card text-center">
                <div class="card-body">
                    
                    <img  src="{{asset('assets/images/users/' .Auth::user()->avatar)}}" class="rounded-circle avatar-lg img-thumbnail" alt="profile-image">

                    <h4 class="mb-0 mt-2">{{ $colaborador->name }}</h4>
                    <p class="text-muted font-14">{{ $colaborador->funcao }}</p>
                   

                    <button type="button" class="btn btn-primary btn-sm mb-2" data-bs-toggle="modal" data-bs-target="#signature">Nova Assinatura</button>
                   
                    <div class="text-start mt-3">
                        <h4 class="font-13 text-uppercase">Sobre Mim :</h4>
                        <p class="text-muted font-13 mb-3">
                            Pequena descrição sobre mim.
                        </p>
                        <p class="text-muted mb-2 font-13"><strong>Nome :</strong> <span class="ms-2">{{ $colaborador->name }}</span></p>

                        
                        <p class="text-muted mb-2 font-13"><strong>Email :</strong> <span class="ms-2 ">{{ $colaborador->email }}</span></p>

                       
                    </div>

                    <ul class="social-list list-inline mt-3 mb-0">
                        <li class="list-inline-item">
                            <a href="javascript: void(0);" class="border-primary text-primary">
                                @foreach($signatures as $signature)
                                <img  src="{{asset('assets/images/users/' .$signature->signature)}}" alt="e-signature">

                                @endforeach
                            </a>
                        </li>
                        
                    </ul>
                </div> <!-- end card-body -->
            </div> <!-- end card -->

           

        </div> <!-- end col-->

        <div class="col-xl-8 col-lg-7">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
                        <li class="nav-item">
                            <a href="#aboutme" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
                                Sobre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#timeline" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0 active">
                               Meus Agregados
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#settings" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
                                Definições
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane" id="aboutme">

                            <h5 class="text-uppercase"><i class="mdi mdi-briefcase me-1"></i>
                                Experiencia</h5>

                            <div class="timeline-alt pb-0">
                                <div class="timeline-item">
                                    <i class="mdi mdi-circle bg-info-lighten text-info timeline-icon"></i>
                                    <div class="timeline-item-info">
                                        <h5 class="mt-0 mb-1">{{ $colaborador->funcao }}</h5>
                                        <p class="font-14">multitel Serviços de Telecomunicação <span class="ms-2 font-12">Ano: 2023</span></p>
                                        <p class="text-muted mt-2 mb-0 pb-3">Resumo da tarefa que desempenho neste momento.</p>
                                    </div>
                                </div>

                            </div>
                            <!-- end timeline -->        

                            <h5 class="mb-3 mt-4 text-uppercase"><i class="mdi mdi-cards-variant me-1"></i>
                                Meus Projetos</h5>
                            <span>Nesta sesção estara a lista dos projectos desempenhados ao longo do tempo</span>
                        </div> <!-- end tab-pane -->
                        <!-- end about me section content -->

                        <div class="tab-pane show active" id="timeline">

                        <h5 class="text-uppercase"><i class="mdi mdi-account-supervisor me-1"></i> 
                                AGREGADO FAMILIAR</h5>
                            
                            @foreach($agregados as $agregado)
                            @include('tecnico.modals.agregado_detail')
                            @include('tecnico.modals.clinicos')
                             

                            <div class="timeline-alt pb-0">
                                <div class="timeline-item">
                                    <i class="mdi mdi-circle bg-info-lighten text-info timeline-icon"></i>
                                    <div class="timeline-item-info">
                                        <h5 class="mt-0 mb-1" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#agregado_detail{{$agregado->id}}">{{ $agregado->agregado }}</h5>
                                        <p class="font-14">{{$agregado->grau}}
                                        @php
    $birthdate = Carbon::createFromFormat('Y-m-d', $agregado->idade);
    $age = $birthdate->diffInYears(Carbon::now());
@endphp

                                             <span style="cursor:pointer" class="ms-2 font-12" data-bs-toggle="modal" data-bs-target="#clinicos{{$agregado->id}}"> ({{$age}} anos de idade)

                                             </span></p>
                                             <ul>
                                             
                                           
                                        @foreach($clinicos as $clinico)
                                      
                                        @include('tecnico.modals.clinicos_detail')
                                        @if($clinico->agregado == $agregado->id)
                                        <li>
                                        <span style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#clinicos_detail{{$clinico->id}}" class="text-muted mt-2 mb-0 pb-3">{{$clinico->quadro}}.</p>
                                       
                                        
                                        </li>
                                        
                                        @endif
                                        @endforeach
                                        </ul>
                                       
                                    </div>
                                </div>

                            </div>


                            @endforeach

                           
                            <!-- end comment box -->
                            <div class="text-center">

                            <a class="btn btn-primary btn-sm" href="#" data-bs-toggle="modal" data-bs-target="#agregados">Adicionar Agregado</a>

                            </div>

                            
                        </div>
                        <!-- end timeline content-->

                       <div class="tab-pane" id="settings">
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
                                            <label for="lastname" class="form-label">email</label>
                                            <input type="email" class="form-control" id="lastname" placeholder="Enter last name" value="{{ $colaborador->email }}" name="email">
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row -->

                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="userbio" class="form-label">Bio</label>
                                            <textarea class="form-control" id="userbio" rows="4" placeholder="Escreva acerca de ti e do trabalhoq ue desempenha na sua area" name="descricao" style="resize:none"></textarea>
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row -->

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="useremail" class="form-label">Nova Senha</label>
                                            <input type="password" class="form-control" id="useremail" placeholder="Enter email" name="senha" required >
                                            <span class="form-text text-muted"><small>Caso queiras mudar a sua <a href="javascript: void(0);">senha</a></small></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="userpassword" class="form-label">repetir senha</label>
                                            <input type="password" class="form-control" id="userpassword" placeholder="Enter password" name="senha_r" required>
                                            <span class="form-text text-muted"><small>a senha deve ser a mesma </span>
                                        </div>
                                    </div> <!-- end col -->
                                   
									
                                </div> <!-- end row -->
								<div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="userpassword" class="form-label">Função que desempenha</label>
                                            <input type="text" class="form-control" id="userpassword" placeholder="Enter password" name="funcao" value="{{ $colaborador->funcao }}">
                                            
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                    <label class="control-label form-label">carregar imagem</label>
                                    <input class="form-control" type="file" name="avatar" id="event-title" required="" accept="image/*">
                                    <div class="invalid-feedback">Carregue uma imagem valida (jpg,png)</div>
                                </div>
                                    </div> <!-- end col -->
                                   
									
                                </div> <!-- end row -->
                                <h5 class="mb-3 text-uppercase bg-light p-2"><i class="mdi mdi-earth me-1"></i>Rede Social</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="social-fb" class="form-label">Facebook</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="mdi mdi-facebook"></i></span>
                                                <input type="text" class="form-control" id="social-fb" placeholder="Url">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="social-lin" class="form-label">Linkedin</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="mdi mdi-linkedin"></i></span>
                                                <input type="text" class="form-control" id="social-lin" placeholder="Url">
                                            </div>
                                        </div>
                                    </div> <!-- end col -->
                                    
                                </div> <!-- end row -->

                               

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="social-sky" class="form-label">Skype</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="mdi mdi-skype"></i></span>
                                                <input type="text" class="form-control" id="social-sky" placeholder="@username">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="social-gh" class="form-label">Github</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="mdi mdi-github"></i></span>
                                                <input type="text" class="form-control" id="social-gh" placeholder="Username">
                                            </div>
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
@endif
@endforeach
@endsection

