 <!-- Start Content-->
 @extends('director.layouts.director')
 @section('content')
 <style>
table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {background-color: #f2f2f2;}
</style>
 <div class="container-fluid">
 <div class="d-print-none mt-4">
                        <div class="text-end">
                            <a href="javascript:window.print()" class="btn btn-primary"><i class="mdi mdi-printer"></i> Gerar Relatório</a>
                           
                        </div>
                    </div>  
                        
    <!-- start page title -->
   
    <div class="row">
        <div class="col-4">

        </div>
        <div class="col-4">

        </div>
    <div class="col-4">
        <img  src="{{ asset ('assets/images/m.png') }}" alt="" height="90">
        
        </div>
       
        <div class="col-12">
        <h3><center>RELATÓRIO DE AVALIAÇÃO TRIMESTRAL INDIVIDUAL</center> 
                </h3>
        </div>
        
    </div> 
    <div class="row">
        <div class="col-12">
            
                @foreach($trimestres as $trimestre)
                        <address>
                           
                                <p style="text-align:center"><strong>{{$trimestre->trimestre}}º Trimestre de {{$trimestre->ano}} 

                                @if ($trimestre->trimestre == 1)

                                    
                                    (Jan. Fev. Mar)

                                    @else

                                    @if ($trimestre->trimestre == 2)

                                    
                                   (Abr. Maio. Jun)

                                    @else

                                    @if ($trimerstre->trimestre == 3)

                                    
                                    (Jul. Ago. Set)

                                    @else

                                    
                                  (Out. Nov. Dez)

                                        
                                    @endif
                                        
                                    @endif

                                    @endif
                                </strong></p>
                                
                                
                               
                            </address>
                            @endforeach
        </div>
    </div> 
   <div class="row">
    <div class="col-4">
    @foreach($colaboradores as $colaborador)
            <img  src="{{asset('assets/images/users/' .$colaborador->avatar)}}" alt="" width="200" height="200">
           
            @endforeach
            
          

          
    </div>
    <div class="col-4">
    @foreach ($direccaos as $direccao)


@foreach($colaboradores as $colaborador)
                <p class="font-13"><strong>Colaborador: </strong> &nbsp;{{ $colaborador->name }}</p>
                @foreach($meus as $meu)
                @if($meu->colaborador == $colaborador->id)
               
                @foreach($departamentos as $departamento)
                @if ($departamento->id == $meu->departamento)
                
                <p class="font-13"><strong>Departamento: </strong> &nbsp;{{$departamento->departamento}} </p>
                @endif
                @endforeach
                @endif
                @endforeach
                @endforeach

                
   


<p class="font-13"><strong>Direção: </strong> &nbsp;{{ $direccao->direccao }}</p>
        
        

@endforeach
    </div>
    <div class="col-4">
    @foreach($resultados as $resultado)

<div class="progress-element">
<p class="progress-label"><strong>Resultado Final: {{$resultado->media}}%</strong></p>
<div class="progress-container">
<progress max="100" value="{{$resultado->media}}">{{$resultado->media}}%</progress>

</div>
</div>

@endforeach
@php 
$pos=0;
@endphp 
@foreach($results as $result)

@foreach($nossos as $nosso)

@if($result->colaborador == $nosso->colaborador)
@php 
$pos=$pos +1;
@endphp

@foreach($colaboradores as $colaborador)

@if ($colaborador->id == $nosso->colaborador)

    <p class="progress-label"><strong>Posição na Direção: @php 
    echo ($pos);
    @endphpº em {{$nossos->count()}} </strong></p>
     
    
   
    
@endif

@endforeach


@endif

@endforeach

    



@endforeach

    </div>
   </div> 
    <div class="row">
                       
  <div class="col-sm-12">
  <div style="overflow-x: auto;">
  <table>
    <tr >
      <th>Objectivo Operacional</th>
      <th>Tarefa (s)</th>
      <th>Resultado</th>
      
    </tr>
    @foreach($objectos as $objecto)
    <tr >
                                                        @foreach($objectivos as $objectivo)
                                                        @if($objecto->objectivo == $objectivo->id)
                                                        <td>{{$objectivo->objectivo}}</td>
                                                        @endif
                                                      
                                                        @endforeach
                                                   
                                                    <td>{{$tarefas->where('objectivo','=',$objecto->objectivo)->count()}}</td>
                                                    <td>
                                                        @if($objecto->nota >=100)
                                                        100%
                                                        @else
                                                        {{$objecto->nota}}%
                                                        @endif
                                                    </td>
												
												</tr>
                                                    @endforeach
   

  </table>
</div>

                            
                            </div>

                        </div>
                            
                       
                       
                    </div>
                    <div class="row">
                       
                       <div class="col-sm-12">

                       
                   
                                       
                                       <div style="overflow-x: auto;">
  <table>
  <tr>
      <th>Aspecto Comportamental</th>
      <th>Resultado</th>
      
    </tr>
    @foreach($respostas as $resposta)
    <tr >
                                                       @foreach($aspectos as $aspecto)
                                                       @if($aspecto->id == $resposta->aspecto)
                                                       <td>{{$aspecto->aspecto}}</td>
                                                      
                                                       @endif
                                                     
                                                       @endforeach
                                                  
                                                   <td>{{$resposta->nota}}%</td>
                                               
                                               </tr>
                                                   @endforeach
   

  </table>
</div>
                             
                       </div>
                           
                      
                      
                   </div>
                   <div class="row">
                       
                       <div class="col-sm-12">
                        
                               <p class="font-13"><strong><h5> Resultado trimestral</h5></strong></p>
                         
                                  
                                       
                                       <div style="overflow-x: auto;">
  <table>
  <tr>
    <th>Media dos Objectivos operacionas</th>
    <th>Media Aspectos Comportamentais</th>
     <th>Media Final</th>
    </tr>
    @foreach($resultados as $resultado)
    <tr>
                                                      <td>{{$resultado->objectivos}}%</td>
                                                      <td>{{$resultado->comportamento}}%</td>
                                                      <td>{{$resultado->media}}%</td>
                                               
                                               </tr>
                                                   @endforeach
   

  </table>
</div>
                                      
                                 
                             
                        

                       </div>
                           
                      
                      
                   </div>
    <!-- end page title --> 
               
</div> <!-- container -->
@endsection

