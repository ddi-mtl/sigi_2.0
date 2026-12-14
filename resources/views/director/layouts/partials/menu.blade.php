@php 
use App\Models\Departamento;
use App\Models\Direccao;
use App\Models\Meu;
use App\Models\Meses;
use App\Models\Trimestre;

$directions=Direccao::where('director','=',Auth::user()->id)->get();
$dir=0;
foreach ($directions as $direction)
{
    $dir=$direction->id;
}
$departamentos=Departamento::where('direccao','=',$dir)->get();
$meus=Meu::where('direccao','=',$dir)->get();
$actual=Meses::where('status','current')->first();

$trimestre=Trimestre::where('status','open')->first();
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
                <a  class="side-nav-link" href="{{ route ('director_departamentos') }}">
                    <i class="uil-sitemap"></i>
                     <span class="badge bg-success float-end">{{$departamentos->count()}}</span>
                    <span> Organigrama</span>
                </a>
                
            </li>
             <li class="side-nav-item">
                <a  class="side-nav-link" href="{{ route ('director_colaboradores') }}">
                    <i class="uil-user"></i>
                    <span class="badge bg-success float-end">{{$meus->count()}}</span>
                    <span> Técnicos</span>
                </a>
                
            </li>
            
            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{ route('avaliacao_director')}}">
                    <i class="uil-bag-alt"></i>
                    
                    <span> Avaliação Geral</span>
                </a>
                
            </li>
                    <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarEcommerce" aria-expanded="false" aria-controls="sidebarEcommerce" class="side-nav-link">
                                <i class="uil-store"></i>
                                <span> Objectivos </span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarEcommerce">
                                <ul class="side-nav-second-level">
                                <li>
                                        <a href="{{route ('estrategias')}}">Estratégicos</a>
                                    </li>
                                    <li>
                                        <a href="{{route('director_corrente')}}">Individuais</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('director_objectivoss')}}">Todos</a>
                                    </li>   
                                </ul>
                            </div>
                        </li>
                        <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarE" aria-expanded="false" aria-controls="sidebarE" class="side-nav-link">
                                <i class="uil-store"></i>
                                <span>Minha Avaliação</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarE">
                                <ul class="side-nav-second-level">
                                    <li>
                                        <a href="{{route ('director_tasks')}}">Meus Objectivos</a>
                                    </li>
                                    <li>
                                        <a href="{{route('director_avaliacao')}}">Meus Resultados</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                       
                       
                        <hr>
            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{route('director.solicitacao')}}">
                 
                    
                    <span> Solicitações de Férias</span>
                </a>
                
            </li>

            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{route ('director.justificativos')}}">
                 
                    
                    <span> Justificativos de Faltas (Direção)</span>
                </a>
                
            </li>
           
            <li class="side-nav-item">
                            <a data-bs-toggle="collapse" href="#sidebarEcommercet" aria-expanded="false" aria-controls="sidebarEcommerce" class="side-nav-link">
                                <i class="uil-money-bill-stack"></i>
                                <span>Processos</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <div class="collapse" id="sidebarEcommercet">
                                <ul class="side-nav-second-level">
                                <li>
                                        <a href="{{route ('processos.todos')}}">Todos Processos</a>
                                    </li>
                                    @if(Auth::user()->funcao == 'CEO' || Auth::user()->funcao == 'CTO')

                                    <li>
                                        <a href="{{route('processos.peloro')}}">Meus Processos</a>
                                    </li>

                                    @else

                                    <li>
                                        <a href="{{route('processos.direccao')}}">Meus Processos</a>
                                    </li>

                                    @endif

                                    
                                   
                                </ul>
                            </div>
                        </li>
                        

                        <li class="side-nav-item">
                <a  class="side-nav-link" href="{{ route('director.meritos', ['month' => $actual->mes]) }}">
                 
                    
                    <span> Méritos de Compra</span>
                </a>
                
            </li>
           
                     
          
        </ul>

        
        <!-- end Help Box -->
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>