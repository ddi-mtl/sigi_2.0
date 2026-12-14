<!-- Compose Modal -->
<div id="justificativos_preview{{$falta->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Anexos da Justificação</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="p-3">
                <div class="modal-body">
                
                <table class="table table-bordered table-centered mb-0">
    <thead>
        @if($anexos->where('falta', $falta->id)->count() > 0)
        <tr>
           
            <th class="text-center">Anexos</th>
        </tr>
        @else
        <h4><i class="text-secondary">Sem Ficheiros Anexados...</i></h4>
        @endif
    </thead>
    <tbody>
        @php 
        $count = 0;
        @endphp

        @foreach($anexos as $anexo)
        @if($anexo->falta == $falta->id)
        <tr>
            <td class="table-user">
                @php 
                $count++;
                @endphp
                <a href="{{ route('justificativo.preview', ['filename' => $anexo->anexo]) }}" target="_blank"><i class="text-primary">Anexo {{$count}}</i>
            </a>
   
            </td>
           
        </tr>
        @endif
        @endforeach
    </tbody>
</table>



             
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->




