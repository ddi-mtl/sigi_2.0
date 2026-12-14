<div class="modal fade task-modal-content" id="prev_recibo{{$recibo->id}}" tabindex="-1" role="dialog" aria-labelledby="TaskDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TaskDetailModalLabel">Recibo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="modal-body px-4 pb-4 pt-0">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                @php
                                    $filePath = public_path('assets/images/users/' . $recibo->recibo);
                                    $fileExists = file_exists($filePath);
                                  //  echo $filePath; // Depuração para verificar o caminho
                                @endphp
                                @if ($fileExists)
                                    <iframe src="{{ asset('assets/images/users/' . $recibo->recibo) }}" frameborder="0" width="100%" height="500px"></iframe>
                                @else
                                    <p>Recibo não encontrado.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
