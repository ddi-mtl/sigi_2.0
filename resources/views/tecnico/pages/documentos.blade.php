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
                <h4 class="page-title">Documentos</h4>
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
                            <a href="#navbar-example-preview" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                Notas Internas ( 0 )
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#navbar-example-code" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                Despachos ( 0 )
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#navbar-example-processo" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                               Processos ( 0 )
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane" id="navbar-example-preview">
                            <h1>Notas</h1>
                        </div>
                        <div class="tab-pane show active" id="navbar-example-code">
                            <h1>Despachos</h1>
                        </div>
                        <div class="tab-pane" id="navbar-example-processo">
                            <h1>Processos</h1>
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
