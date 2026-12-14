<div class="navbar-custom">
  <ul class="list-unstyled topbar-menu float-end mb-0">
      <li class="dropdown notification-list d-lg-none">
          <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
              <i class="dripicons-search noti-icon"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-animated dropdown-lg p-0">
              <form class="p-3">
                  <input type="text" class="form-control" placeholder="procurar ..." aria-label="Recipient's username">
              </form>
          </div>
      </li>
      <li class="dropdown notification-list">
          <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
              <i class="dripicons-bell noti-icon noti"></i>
             
              <span class="noti-icon-badge"></span>
             
              
          </a>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg">

              <!-- item-->
              <div class="dropdown-item noti-title">
                  <h5 class="m-0">
                      <span class="float-end">
                          <a href="javascript: void(0);" class="text-dark">
                              <small>Clear All</small>
                          </a>
                      </span>Notificações
                  </h5>
              </div>


              <div style="max-height: 230px;" data-simplebar="">
                                        <!-- item-->

                                        @if(Auth::user()->funcao == "CEO")

                                        <a  href="{{route ('director.todos')}}" class="dropdown-item notify-item">
                                            <div class="notify-icon bg-primary">
                                                <i class="mdi mdi-comment-account-outline"></i>
                                                 
                                            </div>
                                          
                                                <p class="notify-details">solicitação ferias
                                                    <small class="text-muted"> Novos Pedidos de Solicitação de Férias</small>
                                                </p>
                                          
                                            
                                           
                                        </a>
                                        <a  href="{{route ('director.baixa')}}" class="dropdown-item notify-item">
                                            <div class="notify-icon bg-primary">
                                                <i class="mdi mdi-comment-account-outline"></i>
                                                 
                                            </div>
                                          
                                                <p class="notify-details">Solicitação Baixa Médica
                                                    <small class="text-muted"> Novos Pedidos de Baixa Médica</small>
                                                </p>
                                          
                                            
                                           
                                        </a>

                                        @else

                                       
                                        @endif

                                       
                                       
                                    </div>


             
              <!-- All-->
         
            
             

          </div>
      </li>
      
     
      <li class="dropdown notification-list d-none d-sm-inline-block">
          <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
              <i class="dripicons-view-apps noti-icon"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated dropdown-lg p-0">

              <div class="p-2">
                  <div class="row g-0">
                      <div class="col-6">
                      <a class="dropdown-icon-item"  href="{{ route ('vacations') }}">
                              <img src="{{ asset ('assets/images/brands/ss.png') }}" alt="Ferias">
                              <span>Solicitação de Férias</span>
                          </a>
                      </div>
                      <div class="col-6">
                          <a class="dropdown-icon-item" href="{{route('guias')}}">
                              <img src="{{ asset ('assets/images/brands/guia.webp') }}" alt="G. Medica">
                              <span>Guia Médico</span>
                          </a>
                      </div>
                      <div class="col-6">
                          <a class="dropdown-icon-item" href="#">
                          <img src="{{ asset ('assets/images/brands/frotta.png') }}" alt="Frota">
                              <span>Solicitar Transporte</span>
                          </a>
                      </div>
                      <div class="col-6">
                      <a class="dropdown-icon-item" href="{{route('falta.director')}}">
                              <img src="{{ asset ('assets/images/brands/falta.png') }}" alt="Falta">
                              <span>Justificar Falta</span>
                          </a>
                      </div>
                      <div class="col-6">
                          <a class="dropdown-icon-item"  href="{{route('recibo.director')}}">
                              <img src="{{ asset ('assets/images/brands/recibo.png') }}" alt="Falta">
                              <span>Recibos de Sálarios</span>
                          </a>
                      </div>
                      <div class="col-6">
                          <a class="dropdown-icon-item" href="{{route ('kpi.meus')}}">
                              <img src="{{ asset ('assets/images/brands/kpi.png') }}" alt="Falta">
                              <span>KPS</span>
                          </a>
                      </div>
                  </div>

                 
              </div>

          </div>
      </li>

  

      <li class="dropdown notification-list">
          <a class="nav-link dropdown-toggle nav-user arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
              <span class="account-user-avatar"> 
                  <img  src="{{asset('assets/images/users/' .Auth::user()->avatar)}}" alt="user-image" class="rounded-circle">
                 
              </span>
              <span>
                  <span class="account-user-name">{{ Auth::user()->name }}</span>
                  <span class="account-position">{{ Auth::user()->funcao }}</span>
              </span>
          </a>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated topbar-dropdown-menu profile-dropdown">
              <!-- item-->
              <div class=" dropdown-header noti-title">
                  <h6 class="text-overflow m-0">Bem Vindo  !</h6>
              </div>

             <!-- item-->
             <a href="{{ route('perfil') }}" class="dropdown-item notify-item">
                <i class="mdi mdi-account-circle me-1"></i>
                <span>Minha Conta</span>
            </a>

              <!-- item-->
              <a href="javascript:void(0);" class="dropdown-item notify-item">
                  <i class="mdi mdi-account-edit me-1"></i>
                  <span>Definições</span>
              </a>

              <!-- item-->
              <a href="javascript:void(0);" class="dropdown-item notify-item">
                  <i class="mdi mdi-lifebuoy me-1"></i>
                  <span>Suporte & Ajuda</span>
              </a>

              <!-- item-->
              <a href="javascript:void(0);" class="dropdown-item notify-item">
                  <i class="mdi mdi-lock-outline me-1"></i>
                  <span>Fechar Ecran</span>
              </a>

              <!-- item-->
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item notify-item"><i class="mdi mdi-logout me-1"></i>
                    <span>Sair</span></button>
              </form>
              
          </div>
      </li>

  </ul>
  <button class="button-menu-mobile open-left">
      <i class="mdi mdi-menu"></i>
  </button>
  <div class="app-search dropdown d-none d-lg-block">
      <form>
          <div class="input-group">
              <input type="text" class="form-control dropdown-toggle" placeholder="Procurar..." id="top-search">
              <span class="mdi mdi-magnify search-icon"></span>
              <button class="input-group-text btn-primary" type="submit">Procurar</button>
          </div>
      </form>

     
  </div>
</div>