@extends('chefe.layouts.chefe')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">Recibos de Vencimento</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="bordered-tabs-preview">
                            <ul class="nav nav-tabs nav-bordered mb-3">
                                @foreach($anos as $ano)
                                <li class="nav-item">
                                    <a href="#home{{$ano->id}}" data-bs-toggle="tab" aria-expanded="{{ $ano->status == 'open' ? 'true' : 'false' }}" class="nav-link">
                                        <i class="mdi mdi-home-variant d-md-none d-block"></i>
                                        <span class="d-none d-md-block">{{$ano->ano}}</span>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                            <div class="tab-content">
                                @foreach($anos as $ano)
                                <div class="tab-pane{{ $ano->status == 'open' ? ' show active' : '' }}" id="home{{$ano->id}}">
                                    <div class="row">
                                    @foreach ($recibos as $recibo)
                                        @if($recibo->ano == $ano->id)
                                        @include('modals.recibo')  
                     
                                        <div class="col-lg-3">
                                        <div class="card widget-flat">
                                            <div class="card-body">
                                                <div class="float-end">
                                                    <i class="mdi mdi-eye widget-icon" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#recibo{{$recibo->id}}"></i>
                                                    
                 
                                                </div>
                                                
                                                
                                                @foreach($meses as $mes)
                                                            @if( $mes->id == $recibo->mes )
                                                            
                                                            <h5 class="text-muted fw-normal mt-0" title="Number of Customers">Recibo {{$mes->mes}}</h5>
                                                
                                                            @endif
                                                            @endforeach
                                                            @if($recibo->status == 'enviado')
                                                         
                                                            <h5 class="mt-3 mb-3 text-warning"><i class="mdi mdi-hand-right"></i> Reclamação</h5>

                                                            @else
                                                            <h5 class="mt-3 mb-3 text-ligth">.</h5>
                                                            
                                                            @endif
                                               
                                                <p class="mb-0 text-muted">
                                                    @if($recibo->status == 'enviado')
                                                    <span class="text-warning me-2" style="cursor:pointer"><i class="mdi mdi-alert"></i>Visualize e Assine  o Recibo</span>
                                                    @else
                                                    <span class="text-success me-2" style="cursor:pointer"> Recibo Assinado</span>
                                                    @endif
                                                   
                                                   
                                                </p>
                                            </div> <!-- end card-body-->
                                        </div> <!-- end card-->
                                    </div> <!-- end col-->
                                    @endif
                                        @endforeach
                                      
                                        
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<script>
    function showAlert() {
        Swal.fire({
            title: "Aviso",
            text: "Não pode assinar sem visualizar o documento!",
            icon: "warning",
        });
    }
</script>

@endsection
