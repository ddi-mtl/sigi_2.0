@extends('director.layouts.director')
@section('content')

<!-- Start Content-->
<div class="container-fluid">
    
    <!-- Start Page Title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Desempenho</a></li>
                        <li class="breadcrumb-item active">Director</li>
                    </ol>
                </div>
                <h4 class="page-title">Objectivos Estratégicos</h4>
            </div>
        </div>
    </div>     
    <!-- End Page Title --> 

    <!-- Stats Cards Row -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card widget-inline">
                <div class="card-body p-0">
                    <div class="row g-0">
                        
                        <!-- Estratégias Card -->
                        <div class="col-sm-6 col-xl-3">
                            <div class="card shadow-none m-0">
                                <div class="card-body text-center">
                                    <i class="dripicons-checklist text-muted" style="font-size: 24px;"></i>
                                    <h3><span>{{ $estrategias->count() }}</span></h3>
                                    <p class="text-muted font-15 mb-0">Estratégias</p>
                                </div>
                            </div>
                        </div>

                        <!-- Cancelados Card -->
                        <div class="col-sm-6 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-checklist text-muted" style="font-size: 24px;"></i>
                                    <h3><span>0</span></h3>
                                    <p class="text-muted font-15 mb-0">Cancelados</p>
                                </div>
                            </div>
                        </div>

                        <!-- Em Execução Card -->
                        <div class="col-sm-6 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-checklist text-muted" style="font-size: 24px;"></i>
                                    <h3><span>10</span></h3>
                                    <p class="text-muted font-15 mb-0">Em Execução</p>
                                </div>
                            </div>
                        </div>

                        <!-- Nivel de Execução Card -->
                        <div class="col-sm-6 col-xl-3">
                            <div class="card shadow-none m-0 border-start">
                                <div class="card-body text-center">
                                    <i class="dripicons-graph-line text-muted" style="font-size: 24px;"></i>
                                    <h3><span>23%</span> <i class="mdi mdi-arrow-up text-success"></i></h3>
                                    <p class="text-muted font-15 mb-0">Nivel de Execução</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Stats Cards Row -->

    <!-- Main Content Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    
                    <!-- Card Header with Dropdown -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="header-title">Objectivos estratégicos Gerais/2023</h4>
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="mdi mdi-dots-vertical"></i>
                            </a>
                            <!-- Dropdown menu would go here -->
                        </div>
                    </div>
                    
                    <p class="mb-3"><b>0</b> completados</p>

                    <!-- Strategies Table -->
                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap table-hover mb-0">
                            <tbody>
                                @foreach ($estrategias as $index=> $estrategia)
                                <tr>
                                    <td>
                                        <h5 class="font-14 my-1"><a href="javascript:void(0);" class="text-body">{{ $estrategia->estrategia }}</a></h5>
                                        <span class="text-muted font-13">{{ $estrategia->created_at }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted font-13">Status</span> <br>
                                        <span class="badge badge-warning-lighten">{{ $estrategia->status }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted font-13">Trimestre de referência</span>
                                        <h5 class="font-14 mt-1 fw-normal">{{ $estrategia-> $index + 1 }}º Trimestre</h5>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- End Strategies Table -->

                </div>
            </div>
        </div>
    </div>
    <!-- End Main Content Row -->
    
</div>
<!-- End Container -->

@endsection