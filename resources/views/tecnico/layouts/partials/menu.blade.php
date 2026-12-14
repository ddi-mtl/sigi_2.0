@php 
use App\Models\Meu;
use App\Models\Meses;
use App\Models\Interino;
$capital=Meu::where('departamento',7)->where('colaborador',Auth::user()->id)->first();
$apoio=Meu::where('departamento',19)->where('colaborador',Auth::user()->id)->first();
$actual=Meses::where('status','current')->first();
$internos=Interino::where('interino',Auth::user()->id)->first();
$ano = date('Y');
@endphp 

<div class="leftside-menu">
    
    <!-- LOGO -->
    <a href="#" class="logo text-center logo-light">
        <span class="logo-lg">
        <img src="{{asset ('assets/images/m.png')}}" alt="" width="250" height="85">
        </span>
        <span class="logo-sm">
        <img src="{{asset ('assets/images/m.png')}}" alt="" width="250" height="85">
        </span>
    </a>

    <!-- LOGO -->
    <a href="#" class="logo text-center logo-dark">
        <span class="logo-lg">
        <img src="{{asset ('assets/images/m.png')}}" alt="" width="250" height="85">
        </span>
        <span class="logo-sm">
        <img src="{{asset ('assets/images/m.png')}}" alt="" width="250" height="85">
        </span>
    </a>
<br><br>

    <div class="h-100" id="leftside-menu-container" data-simplebar="">

        <!--- Sidemenu -->
        <ul class="side-nav">

            <li class="side-nav-title side-nav-item">Navegação</li>

            <li class="side-nav-item">
                <a  href="{{ route ('dashboard') }}"  class="side-nav-link">
                    <i class="uil-home-alt"></i>
                  
                    <span> Dashboards </span>
                </a>
                
            </li>

            @include('relatorio._menu_link')
            <li class="side-nav-title side-nav-item">Menu de opções</li>
           
            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{route ('tecnico_avaliacao')}}">
                    <i class="uil-presentation-lines-alt"></i>
                    
                    <span>Meus Resultados</span>
                </a>
                
            </li>
            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{ route ('tecnico_tarefas') }}">
                    <i class=" uil-clipboard-notes"></i>
                    <span class="badge bg-success float-end"></span>
                    <span>Minhas Tarefas</span>
                </a>
                
            </li>
            <hr>
            @if($capital)
            <li class="side-nav-item">
            <a class="side-nav-link" href="{{ route('capital.ferias', ['ano' => date('Y')]) }}">Solicitações de Férias</a>

                                    </li>
                                    <li class="side-nav-item">
                <a  class="side-nav-link" href="{{route('guias_novas')}}">
                 
                    <span class="badge bg-success float-end"></span>
                    <span>Guias Médicas</span>
                </a>
                
            </li>
           
            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{route('faltas.capital')}}">
                 
                    <span class="badge bg-success float-end"></span>
                    <span>Justificativos de Faltas (Geral)</span>
                </a>
                
            </li>

           

            <li class="side-nav-item">
            <a  class="side-nav-link" href="{{route ('processar.recibos',['month' => $actual->mes])}}">Processar Recibos</a> 
                                    </li>

            
             @endif
             @if(Auth::user()->email == 'manuel.dala@multitel.co.ao')
             <li class="side-nav-item">
            <a  class="side-nav-link" href="{{route ('documentos_all')}}">
                <i class=" uil-clipboard-notes"></i>
                <span>Documentos</span>
                </a>
            </li>

             <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarForms" aria-expanded="false" aria-controls="sidebarForms" class="side-nav-link">
                            <i class="mdi mdi-truck-fast font-18"></i>
                                <span> Gestão da Frota</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarForms">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="{{route('veiculos')}}">Veículos</a>
                                    </li>
                                   <!-- Add a form with a hidden input field -->
                                    <form method="GET" action="{{ route('pedidos', ['month' => $actual->mes]) }}">
                                     
                                        <li>
                                            <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Solicitações</a>
                                        </li>
                                    </form>

                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
            <a  class="side-nav-link" href="{{ route('logistica.compras', ['month' => $actual->mes]) }}">Solicitações de Compras (Logistica)</a>
                                    </li>
                                    <li class="side-nav-item">
            <a  class="side-nav-link" href="{{ route('financas.compras', ['month' => $actual->mes]) }}">Solicitações de Compras (Tesouraria)</a>
                                    </li>
             @endif
            

             <hr>
          @if(!empty($internos))
          <li class="side-nav-item">
            <a  class="side-nav-link" href="{{route ('interinar.chefia')}}">Interinar {{$internos->cargo_interinado}}</a>
          </li>
          @endif  

          
        </ul>

        
        <!-- end Help Box -->
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>