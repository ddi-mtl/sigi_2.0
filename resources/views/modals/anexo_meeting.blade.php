<div class="modal fade task-modal-content" id="anexo_meeting{{$evidencia->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Evidência da Reunião</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                @php
                                    $fileExtension = pathinfo(asset('assets/images/users/' . $evidencia->anexo), PATHINFO_EXTENSION);
                                @endphp

                                @if(in_array($fileExtension, ['png', 'jpg', 'jpeg', 'gif']))
                                    <!-- Image preview -->
                                    <img src="{{ asset('assets/images/users/' . $evidencia->anexo) }}" class="img-fluid" alt="Imagem">
                                @elseif($fileExtension == 'pdf')
                                    <!-- PDF preview -->
                                    <iframe src="{{ asset('assets/images/users/' . $evidencia->anexo) }}" frameborder="0" width="100%" height="500px"></iframe>
                                @elseif(in_array($fileExtension, ['doc', 'docx']))
                                    <!-- Google Docs Viewer for .doc/.docx -->
                                    <iframe src="https://docs.google.com/gview?url={{ asset('assets/images/users/' . $evidencia->anexo) }}&embedded=true" frameborder="0" width="100%" height="500px"></iframe>
                                @else
                                    <p>Pré-visualização não disponível para este tipo de arquivo.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
