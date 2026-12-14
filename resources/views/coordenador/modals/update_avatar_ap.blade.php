 <!--  Task details modal -->
 <div class="modal fade task-modal-content" id="update_avatar_ap{{$tarefa->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Evidencias da {{$tarefa->tarefa}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              


            <div id="carouselExampleCaption{{$tarefa->id}}" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner" role="listbox">
                    @php 
                        $count=0;
                    @endphp
                  
                    @foreach ($evidencias as $evidencia)
                        @if ($evidencia->tarefa == $tarefa->id)

                        @php 

                            $count=$count+1;

                        @endphp
                        
                        @if($count == 1)

                        <div class="carousel-item active">

                        @else

                        <div class="carousel-item">

                        @endif

                        
                        <img  src="{{asset('assets/images/users/' .$evidencia->avatar)}}" alt="user-image"  class="d-block img-fluid" alt="evidencia da tarefa">
                        <div class="carousel-caption d-none d-md-block">
                            <h3 class="text-white">{{ $evidencia->descricao }} {{$count}}</h3>
                            <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('delete_evidencia_director') }}" enctype="multipart/form-data"> 

                                @csrf
                                <input type="hidden" name="evidencia" value="{{ $evidencia->id }}">
                                <button class="btn btn-link" type="submit">
                                    <span class="text-danger"><i class="dripicons-trash"></i></span>
                                </button>

                            </form>
                        </div>
                    </div>
                   

                        @endif
                    @endforeach
                  
                   
                   
                </div>
                <a class="carousel-control-prev" href="#carouselExampleCaption{{$tarefa->id}}" role="button" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleCaption{{$tarefa->id}}" role="button" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </a>
            </div>


              
             
              
              
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->