<div class="modal fade task-modal-content" id="processo_publicar{{$processo->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Processo {{$processo->titulo}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" class="needs-validation" name="event-form" id="form-event" novalidate="" action="{{ route('processo.publicar') }}" enctype="multipart/form-data"> 
                    @csrf
                    <input type="hidden" name="documento" value="processo">
                    <input type="hidden" name="processo" value="{{$processo->id}}">
                    <div class="modal-body px-4 pb-4 pt-0">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <iframe class="form-control" src="{{ asset('assets/images/users/' . $processo->anexo) }}" frameborder="0" width="600" height="500"></iframe>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="mensagem">Email</label>
                                    <input type="email" name="comunidade" class="form-control" value="comunidade@multitel.co.ao" placeholder="comunidade@multitel.co.ao" required="">
                                     </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="mensagem">Mensagem</label>
                                    <textarea class="form-control" name="mensagem" id="" cols="30" rows="5" style="resize: none;" required="" placeholder="Escreva uma mensagem para o email da comunidade"></textarea>
                                </div>
                            </div>
                        </div>
                       
                        <div class="row">
                            <div class="col-6">
                            </div>
                            <div class="col-6 text-end">
                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary" id="btn-save-event">Publicar</button>

                           
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


