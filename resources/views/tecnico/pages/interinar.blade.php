@extends('tecnico.layouts.tecnico')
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
                       

                        <li class="nav-item">
                           
                            <a href="#navbar-example-ferias" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">

                              Solicitações de Férias
                            </a>
                        </li>
                        <li class="nav-item">
                           
                           <a href="#navbar-example-faltas" data-bs-toggle="tab" aria-expanded="false" class="nav-link">

                             Justificativos de Faltas
                           </a>
                       </li>
                      
                    </ul>
                    
                    <div class="tab-content">
                    
                    <div class="tab-pane show active" id="navbar-example-ferias">
             <div class="table-responsive-sm">
            <table class="table table-centered mb-0">
            <thead class="table-dark">
                    <tr>
                        <th>Colaborador</th>
                        <th>Email</th>
                        <th>Inicio</th>
                        <th>FIm</th>
                        <th>Total</th>
                        <th>OBS</th>
                        
                    </tr>
                </thead>
                <tbody>
                   
                   
                    @foreach($ferias as $feria)
                    @include('modals.interinar_ferias')
                    <tr data-bs-toggle="modal" data-bs-target="#interinar_ferias{{$feria->id}}" style="cursor:pointer">
                       @foreach($colaboradores as $colaborador)
                       @if($colaborador->id == $feria->colaborador)
                       <td>{{$colaborador->name}}</td>

                    <td>{{$colaborador->email}}</td>
                       @endif
                       @endforeach
                       
                    
                  
                       <td>{{$feria->inicio}}</td>
<td>{{$feria->fim}}</td>
<td>
    <?php
    // Parse the dates using Carbon
    $inicio = \Carbon\Carbon::parse($feria->inicio);
    $fim = \Carbon\Carbon::parse($feria->fim);

    // Calculate the difference in days
    $diferenca = $fim->diffInDays($inicio);

    // Output the difference in days
    echo $diferenca;
    ?>
</td>
<td>
<div class="badge bg-primary text-light p-1">Aprovado</div>
<div class="badge bg-danger text-light p-1">Rejeitado</div>
<div class="badge bg-secondary text-light p-1">A Espera</div>

</td>

                    </tr>
                    @endforeach
                   
                </tbody>
            </table>
        </div>
                         
                        </div>
                       
                    <div class="tab-pane" id="navbar-example-faltas">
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
                    
                   
                    
                    <tr data-bs-toggle="modal" data-bs-target="#interinar_edi" style="cursor:pointer">
                       
                       
                    <td>ooooooooooo</td>
                    
                    <td>pppppppp</td>
                   
                       
                       
                       
                        <td>pppppppppppppppppppp</td>
                        <td>pppppppppppppppppppp</td>
                    </tr>
                   
                </tbody>
            </table>
        </div>
                         
                        </div>
                       

                       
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
