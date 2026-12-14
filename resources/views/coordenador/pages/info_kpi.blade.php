@extends('coordenador.layouts.coordenador')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">SIGI</a></li>
                        <li class="breadcrumb-item"><a href="{{route('kpi.todos')}}">TODOS KPIS</a></li>
                        <li class="breadcrumb-item active">KPI</li>
                    </ol>
                </div>
                <h4 class="page-title">{{$kpi->descricao}}</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <!-- Checkout Steps -->
                    <ul class="nav nav-pills bg-nav-pills nav-justified mb-3" role="tablist">
                        @foreach($direccaos as $direccao)
                        <li class="nav-item">
                            <a href="#info_dir{{$direccao->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 {{ $loop->first ? 'active' : '' }}" role="tab">
                                <span class="d-none d-lg-block">
                                    @if($direccao->sigla=='DCO')
                                        DMN
                                    @else
                                        {{$direccao->sigla}}
                                    @endif
                                </span>
                            </a>
                        </li>
                        @endforeach

                        @foreach($deps as $dep)
                        <li class="nav-item">
                            <a href="#info_dep{{$dep->id}}" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0" role="tab">
                                <span class="d-none d-lg-block">
                                    @if($dep->sigla=='UAQ')
                                        DSQ
                                    @else
                                        {{$dep->sigla}}
                                    @endif
                                </span>
                            </a>
                        </li>
                        @endforeach
                    </ul>

                    <!-- Steps Information -->
                    <div class="tab-content">
                        @foreach($direccaos as $direccao)
                        <div class="tab-pane {{ $loop->first ? 'show active' : '' }}" id="info_dir{{$direccao->id}}" role="tabpanel">                                  
                        <h4>{{$direccao->sigla}}</h4>
                        <div class="row">
    <div class="col-lg-8">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
						<h4 class="header-title">Lista de Indicadores Por Departamento {{$direccao->sigla}}</h4>
                        <p class="text-muted font-14">Abaixo encontram-se uma lista dos indices KPI da direcção supracitada </p>
						<div class="tab-content">
                            <div class="tab-pane show active" id="info_dir{{$direccao->id}}">
                                <div class="table-responsive-sm">
                                    <table class="table table-centered mb-0">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Indicador</th>
                                                <th>Departamento</th>
                                                <th>Meta</th>
                                                <th>Realizado</th>
                                                <th>Desvio</th>
                                                <th>Desvio Passado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($indicadores as $indicador)
                                           @if($indicador->direccao == $direccao->id)
                                           @foreach($indices as $indice)
                                           @if($indice->indicador == $indicador->id)
                                           <tr>
                                            <td>{{$indicador->indicador}}</td>
                                            <td>
                                                @foreach($departamentos as $departamento)
                                                @if($departamento->id == $indicador->departamento)
                                                {{$departamento->sigla}}
                                                @endif
                                                @endforeach
                                            </td>
                                            <td>{{$indice->meta}}</td>
                                            <td>
                                                
                                                @if($indice->realizado == '-1')
                                                ---
                                                @else
                                                {{$indice->realizado}}
                                                @endif
                                            </td>
                                            <td>{{$indice->desvio}}%</td>
                                            @php 
                                            $filteredIndcs = $indcs->where('indicador', $indice->indicador);
                                            $lastDesvioObj = $filteredIndcs->last();
                                            $lastDesvio = $lastDesvioObj ? $lastDesvioObj->desvio : 'Sem';
                                            @endphp 
                                            <td>{{ $lastDesvio }}%</td>
                                           </tr>
                                           @endif
                                           
                                           @endforeach
                                           
                                            @endif
                                            @endforeach
										</tbody>
                                    </table>
                                </div> <!-- end table-responsive-->                     
                            </div> <!-- end preview-->
                        </div> <!-- end tab-content-->
					</div> <!-- end card body-->
                 </div> <!-- end card -->
            </div><!-- end col-->
        </div><!-- end row-->
    </div>
    <div class="col-lg-4">
        <div class="border p-3 mt-4 mt-lg-0 rounded">
            <h4 class="header-title mb-3">Informação Transata Indicadores</h4>
            <div>
  <canvas id="myChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const ctx = document.getElementById('myChart');

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho','Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
      datasets: [{
        label: '# of Votes',
        data: [12, 19, 3, 5, 2, 3],
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
<!-- end table-responsive -->
        </div> <!-- end .border-->
	</div> <!-- end col -->            
</div> <!-- end row-->
                                          
                        </div>
                        @endforeach

                        @foreach($deps as $dep)
                        <div class="tab-pane" id="info_dep{{$dep->id}}" role="tabpanel">
                            <h4>{{$dep->sigla}}</h4>
                            <div class="row">
    <div class="col-lg-8">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
						<h4 class="header-title">Lista de Indicadores Por Departamento</h4>
                        <p class="text-muted font-14">Abaixo encontram-se uma lista dos indices KPI da direcção supracitada </p>
						<div class="tab-content">
                            <div class="tab-pane show active" id="info_dir{{$direccao->id}}">
                                <div class="table-responsive-sm">
                                    <table class="table table-centered mb-0">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Indicador</th>
                                                <th>Departamento</th>
                                                <th>Meta</th>
                                                <th>Realizado</th>
                                                <th>Desvio</th>
                                                <th>Desvio Passado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($indicadores as $indicador)
                                           @if($indicador->departamento == $dep->id)
                                           @foreach($indices as $indice)
                                           @if($indice->indicador == $indicador->id)
                                           <tr>
                                            <td>{{$indicador->indicador}}</td>
                                            <td>
                                                
                                                {{$dep->sigla}}
                                                
                                            </td>
                                            <td>{{$indice->meta}}</td>
                                            <td>@if($indice->realizado == '-1')
                                                ---
                                                @else
                                                {{$indice->realizado}}
                                            @endif</td>
                                            
                                            <td>{{$indice->desvio}}%</td>
                                            @php 
                                            $filteredIndcs = $indcs->where('indicador', $indice->indicador);
                                            $lastDesvioObj = $filteredIndcs->last();
                                            $lastDesvio = $lastDesvioObj ? $lastDesvioObj->desvio : 'Sem';
                                            @endphp 
                                            <td>{{ $lastDesvio }}%</td>
                                           </tr>
                                           @endif
                                           
                                           @endforeach
                                           
                                            @endif
                                            @endforeach
										</tbody>
                                    </table>
                                </div> <!-- end table-responsive-->                     
                            </div> <!-- end preview-->
                        </div> <!-- end tab-content-->
					</div> <!-- end card body-->
                 </div> <!-- end card -->
            </div><!-- end col-->
        </div><!-- end row-->
    </div>
    <div class="col-lg-4">
        <div class="border p-3 mt-4 mt-lg-0 rounded">
            <h4 class="header-title mb-3">Informação Transata Indicadores</h4>
            <div class="table-responsive">
				<table class="table table-centered mb-0">
                    <tbody>
                        <tr>
                            <td>
                                <img src="assets/images/products/product-1.jpg" alt="contact-img" title="contact-img" class="rounded me-2" height="48">
                                <p class="m-0 d-inline-block align-middle">
									<a href="apps-ecommerce-products-details.html" class="text-body fw-semibold">Amazing Modern Chair</a><br><small>5 x $148.66</small>
                                </p>
                            </td>
                            <td class="text-end">$743.30</td>
                        </tr>
                    </tbody>
                </table>
            </div><!-- end table-responsive -->
        </div> <!-- end .border-->
	</div> <!-- end col -->            
</div> <!-- end row-->
                        </div>
                        @endforeach
                    </div> <!-- end tab content-->

                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
    <!-- end row-->

</div> <!-- container -->
@endsection
