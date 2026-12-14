@php 
use App\Models\Meu;
use App\Models\Meses;
use App\Models\Interino;
$capital=Meu::where('departamento',7)->where('colaborador',Auth::user()->id)->first();
$apoio=Meu::where('departamento',19)->where('colaborador',Auth::user()->id)->first();
$actual=Meses::where('status','current')->first();
$internos=Interino::where('interino',Auth::user()->id)->first();
$ano = date('Y');
$qualidade=Meu::where('departamento',6)->where('colaborador',Auth::user()->id)->first();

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


            

            @if($apoio)
            {
                <li class="side-nav-item">
                    <a  class="side-nav-link" href="{{ route('avaliacao_ap') }}">
                        <i class="uil-bag-alt"></i>
                        
                        <span> Avaliaçoes do Team</span>
                    </a>
                    
                </li>

            }@else{
                <li class="side-nav-item">
                    <a  class="side-nav-link" href="{{ route('avaliacao_coordenador') }}">
                        <i class="uil-bag-alt"></i>
                        
                        <span> Avaliaçoes do Team</span>
                    </a>
                    
                </li>

            } @endif
           
             
           
            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{route ('resultados_coordenador')}}">
                    <i class="uil-presentation-lines-alt"></i>
                    
                    <span> Meus Resultados</span>
                </a>
                
            </li>
            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{ route ('tarefas_coordenador') }}">
                    <i class=" uil-clipboard-notes"></i>
                    <span class="badge bg-success float-end"></span>
                    <span>Minhas Tarefas</span>
                </a>
                
            </li>
            <hr>
            @if($apoio)
            <li class="side-nav-item">
            <a  class="side-nav-link" href="{{ route ('apoio.guias') }}">
            <i class="uil-box"></i>
                
                <span>Guias Médicas</span>
            </a>
                                    </li>
                                    <hr>
                                   
                                    @endif
          
          
            <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarBaseUI" aria-expanded="false" aria-controls="sidebarBaseUI" class="side-nav-link">
                                <i class="uil-box"></i>
                                <span>Solicitações de  Férias</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarBaseUI">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a  href="{{route ('coordenador.solicitacao')}}">Meu Departamento</a>
                                    </li>
                                    @if($capital)
                                    <li>
                                      
                                        <a class="side-nav-link" href="{{ route('capital.ferias', ['ano' => date('Y')]) }}">Solicitações de Férias</a>
                                    </li>
                                    @endif
                                    @if($apoio)
                                    <li>
                                        <a href="{{ route ('apoio.ferias') }}">Férias de Directores</a>
                                    </li>
                                    <li>
                                        <a href="{{ route ('apoio.extra.ferias') }}">Férias da direcção geral</a>
                                    </li>
                                    @endif
                                   
                                </ul>
                            </div>
                        </li>
                        @if($capital)
                        <li class="side-nav-item">
                <a  class="side-nav-link" href="{{route('guias_novas')}}">
                 
                    <span class="badge bg-success float-end"></span>
                    <span>Guias Médicas</span>
                </a>
                
            </li>
           
            @endif
           
            <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarBaseUIt" aria-expanded="false" aria-controls="sidebarBaseUI" class="side-nav-link">
                                <i class="uil-box"></i>
                                <span>Justificativos de Faltas</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarBaseUIt">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a  href="{{route ('coordenador.justificativos')}}">Meu Departamento</a>
                                    </li>
                                    @if($capital)
                                    <li>
                                        <a href="{{ route ('faltas.capital') }}">Geral</a>
                                    </li>
                                    @endif
                                  
                                </ul>
                            </div>
                        </li>
           
           

            <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarapoio" aria-expanded="false" aria-controls="sidebarapoio" class="side-nav-link">
                                <i class="uil-store"></i>
                                <span> Objectivos</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarapoio">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="{{ route('apoio_objectivoss')}}">Operacionais</a>
                                    </li>  
                                    <li>
                                        <a href="{{route('gga_colaboradores')}}">Minimos</a>
                                    </li>
                                    
                                </ul>
                            </div>
                        </li>
            
            <li class="side-nav-item">
            <a  class="side-nav-link" href="{{route ('geral.assinaturas')}}">E-Assinaturas</a>
            </li>

            <li class="side-nav-item">
            <a  class="side-nav-link" href="{{route ('documentos')}}">Documentos</a>
            </li>

           
            <hr>

            @if($qualidade)
            <li class="side-nav-item">
            <a  class="side-nav-link" href="{{route ('processos')}}">Processos</a>
            </li>
            @endif
            
            <li class="side-nav-item">
    <a data-bs-toggle="collapse" href="#sidebarEcommerce" aria-expanded="false" aria-controls="sidebarEcommerce" class="side-nav-link">
        <i class="uil-store"></i>
        <span> Definição de Mínimos </span>
        <span class="menu-arrow"></span>
    </a>
    <div class="collapse" id="sidebarEcommerce">
        <ul class="side-nav-second-level">
            <li>
                <a href="{{route('estrategias')}}">Estratégicos</a>
            </li>
            <li>
                <a href="{{route('coordenador_corrente')}}">Individuais</a>
            </li>
            <li>
                <a href="{{ route('coordenador_objectivoss')}}">Ver de todos</a>
            </li>   
        </ul>
    </div>
</li>

 <a href="{{ route('meeting', ['month' => $actual->mes]) }}">Lista</a>


          
           

         
           

          
        </ul>

        
        <!-- end Help Box -->
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>