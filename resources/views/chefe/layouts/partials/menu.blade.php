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
        <a  class="side-nav-link" href="{{route ('chefe_avaliacao')}}">
            <i class="uil-presentation-lines-alt"></i>
            
            <span>Meus Resultados</span>
        </a>
        
    </li>
    
     
    <li class="side-nav-item">
        <a  class="side-nav-link" href="{{ route('avaliacao_chefe') }}">
            <i class="uil-bag-alt"></i>
            
            <span> Avaliaçoes do Team</span>
        </a>
        
    </li>
   
    <li class="side-nav-item">
        <a  class="side-nav-link" href="{{ route ('tarefas_chefe') }}">
            <i class=" uil-clipboard-notes"></i>
            <span class="badge bg-success float-end"></span>
            <span>Minhas Tarefas</span>
        </a>
        
    </li>
    <hr>
    <li class="side-nav-item">
        <a data-bs-toggle="collapse" href="#sidebarBaseUI" aria-expanded="false" aria-controls="sidebarBaseUI" class="side-nav-link">
            <i class="uil-box"></i>
            <span>Solicitações de  Férias</span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="sidebarBaseUI">
            <ul class="side-nav-second-level">
                <li>
                    <a  href="{{route ('chefe.solicitacao')}}">Meu Departamento</a>
                </li>
            </ul>
        </div>
    </li>

  
</ul>


<!-- end Help Box -->
<!-- End Sidebar -->

<div class="clearfix"></div>

</div>

</div>