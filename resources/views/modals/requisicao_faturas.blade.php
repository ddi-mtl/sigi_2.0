 <!-- Compose Modal -->
 <div id="requisicao_faturas{{$peticao->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="compose-header-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-primary">
                <h4 class="modal-title" id="compose-header-modalLabel">Faturas do Mérito</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
          
                <div class="modal-body">
                
                  <h5>Faturas Proformas</h5>
                 
                  <table class="table table-hover table-centered mb-0">
    <thead>
        <tr>
            <th>Fornecedor</th>
            <th>Proforma</th>
            <th>Outra Proforma</th>
           
        </tr>
    </thead>
    <tbody>
    @foreach($demandas as $demanda)
        @if($demanda->peticao == $peticao->id)
            <tr>
                <td><span class="badge bg-primary"> {{$demanda->fornecedor}}</span></td>
                <td>
                    <a href="{{ asset('assets/images/users/' . $demanda->factura_proforma) }}" target="_blank">
                        <i class="mdi mdi-file-pdf-outline font-18" style="cursor:pointer"></i>
                    </a>
                </td>
                @php
                    // Fetch similar demands for the current demand
                    $similarDemands = $similares->where('demanda', $demanda->id);
                @endphp

                {{-- Display similar demands --}}
                @foreach($similarDemands as $similare)
                    <td>
                        <a href="{{ asset('assets/images/users/' . $similare->factura_proforma) }}" target="_blank">
                            <i class="mdi mdi-file-pdf-outline font-18" style="cursor:pointer"></i>
                        </a>
                    </td>
                @endforeach

                
            </tr>
        @endif
    @endforeach
</tbody>

</table>

                  
                  
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->







