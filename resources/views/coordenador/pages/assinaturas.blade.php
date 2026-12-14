@extends('coordenador.layouts.coordenador')
@section('content')
<div class="container-fluid">
@include('modals.add_signature') 

     <!-- start page title -->
     <div class="row">
        
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                                            <li class="breadcrumb-item active">Assinaturas</li>
                                        </ol>
                                    </div>
                                    <h4 class="page-title">Assinaturas Electrónicas
                            </div>
                        </div>     
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <!-- Page title and breadcrumb -->
                <!-- ... Your existing code ... -->
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <!-- ... Your existing code ... -->
                    <div class="tab-content">
                        <div class="tab-pane show active" id="bordered-tabs-preview">
                            <ul class="nav nav-tabs nav-bordered mb-3">
                             
                                    <li class="nav-item">
                                     
                                            <a href="#home" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                       
                                        </a>
                                    </li>
                            
                            </ul>

                            <div class="tab-content">

                                        <div class="tab-pane show active" id="home">
                                       
                                        <a class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#add_signature"> Nova Assinatura</a>                                           
                                   
                                  
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-centered w-100 dt-responsive nowrap" id="products-datatable">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Colaborador</th>
                                                                    <th>Email</th>
                                                                    <th>Assinatura</th>
                                                                    
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($colaboradores as $colaborador)
                                                                    <tr>
                                                                        <td>{{$colaborador->name}}</td>
                                                                        <td>{{$colaborador->email}}</td>
                                                                       
                                                                        @if($assinaturas->where('colaborador',$colaborador->id)->count() > 0)
                                                                       @foreach($assinaturas as $assinatura)
                                                                       @if($assinatura->colaborador == $colaborador->id)
                                                                       @include('modals.edit_signature') 
                                                                       <td class="table-action">

                                                                       <img style="width: 100px;"  src="{{asset('assets/images/users/' .$assinatura->signature)}}" alt="assinatura">
                                                                       <a href="#" class="action-icon text-primary" data-bs-toggle="modal" data-bs-target="#edit_signature{{$assinatura->id}}"> <i class="mdi mdi-square-edit-outline"></i></a>
                                                                    
                 
                                                                      
                                                                      </td>
                                                                           
                                                                     @endif
                                                                     @endforeach
                                                                       @else
                                                                       <td>
                                                                               <span class="badge bg-warning">Não Definido</span>
                                                                           </td>
                                                                       @endif

                                                                      
                                                                       
                                                                      
                                                                       
                                                                  
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
