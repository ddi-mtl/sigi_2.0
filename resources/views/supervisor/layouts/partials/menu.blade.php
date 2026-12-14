@php 

use App\Models\Trimestre;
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
                <a  class="side-nav-link" href="{{ route ('colaboradores') }}">
                    <i class="uil-users-alt"></i>
                    <span class="badge bg-success float-end">{{ $colaboradores->where('status','!=','null')->count() }}</span>
                    <span> Colaboradores </span>
                </a>
                
            </li>
             <li class="side-nav-item">
                <a  class="side-nav-link" href="{{ route ('departamentos') }}">
                    <i class="uil-sitemap"></i>
                    <span class="badge bg-success float-end">{{ $departamentos->count() }}</span>
                    <span> Departamentos</span>
                </a>
                
            </li>
            <li class="side-nav-item">
                <a  class="side-nav-link" href="{{ route ('direccoes') }}">
                    <i class="uil-bag-alt"></i>
                    <span class="badge bg-success float-end">{{ $direccaos->count() }}</span>
                    <span> Direções</span>
                </a>
                
            </li>
            <li class="side-nav-item">
                <a href="{{ route('geral.tecnicos', ['trimestre' => $trimestre->id]) }}" class="side-nav-link">
                    <i class="uil-store"></i>
                    <span>Resumo Avaliações </span>
                    
                </a>
            </li>
            
            

                        <hr>
                        <li class="side-nav-item">
                <a  class="side-nav-link" href="{{ route ('interinar') }}">
                    <i class="uil-sitemap"></i>
                    <span> Interinar funções</span>
                </a>
                
            </li>


          
        </ul>

        
        <!-- end Help Box -->
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
    <!-- Sidebar -left -->

</div>