
<div class="modal fade task-modal-content" id="objectivos{{$objectivo->trimestre}}" tabindex="-1" role="dialog" aria-labelledby="NewTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="NewTaskModalLabel">Adicionar novo Objectivo</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @foreach($trimestres as $trimestre)

                @if($trimestre->id == $objectivo->trimestre)
                


                <!-- Start Content-->
                    <div class="container-fluid">
                        
                        

                        <div class="row">
                            <div class="col-12">
                               

                                        <!-- Invoice Logo-->
                                        <div class="clearfix">
                                            <div class="float-start mb-3">
                                            <img src="{{asset ('assets/images/m.png')}}" alt="" width="250">
                                            </div>
                                            <div class="float-end">
                                                <h4 class="m-0 d-print-none">Relatório</h4>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-sm-2">
                                               
                                            </div> <!-- end col-->
            
                                            <div class="col-sm-8">
                                                <h2><strong>Definição de objectivos Trimestral</strong></h2>
                                                <address>
                                                    <p style="text-align:center"><strong>{{$trimestre->trimestre}}º Trimestre/{{$trimestre->ano}}</strong></p>
                                                    <p style="text-align:center"><strong>Abr. Mai. Jun</strong></p>
                                                    
                                                   
                                                </address>
                                            </div> <!-- end col-->
            
                                            <div class="col-sm-2">
                                               
                                            </div> <!-- end col-->
                                        </div>  
                                      
                                        <!-- end row --> 
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="clearfix pt-3">
                                                    
                                                </div>
                                            </div> <!-- end col -->
                                            <div class="col-sm-6">
                                                <div class="float-end mt-3 mt-sm-0">
                                                    
                                                    <table>
                                                        <thead>
                                                            <th><strong>Direcção</strong> : Desenho e Inovação</th>
                                                        </thead>
                                                        <thead>
                                                            <th><strong>Trimestre</strong> : {{$trimestre->trimestre}}º</th>
                                                        </thead>
                                                        <thead>
                                                            <th><strong>Ano</strong> : {{$trimestre->ano}}</th>
                                                        </thead>
                                                        <thead>
                                                            <th><strong>O Responsavel</strong> : Ludieco João</th>
                                                        </thead>
                                                        
                                                    </table>
                                                    
                                                </div>
                                                <div class="clearfix"></div>
                                            </div> <!-- end col -->
                                        </div>
                                        <hr>  
                                        <div class="row mt-4">
                                            <div class="col-sm-1">
                                               
                                            </div> <!-- end col-->
            
                                            <div class="col-sm-10">
                                              
                                                <address>
                                                    
                                                    <p class="text-primary" style="text-align:center"><strong><small> MULTITEL -  Serviços de Telecomunicações, Lda</small></strong></p>
                                                    <p style="text-align:center"><strong><small>Rua Cristiano dos Santos, Nº 5-Bairro Miramar-Luanda-Angola</small> </strong></p>
                                                    <p style="text-align:center"><strong><small>Telef: +244 222 704 200 / 923 165 200 Fax: +244 222 337 137 COntribuiente n.º 5401127294</small> </strong></p>
                                                   
                                                    
                                                   
                                                </address>
                                            </div> <!-- end col-->
            
                                            <div class="col-sm-1">
                                               
                                            </div> <!-- end col-->
                                        </div> 
                                        
                                        <h1><STRONG>PRIMEIRA  DIVISAO</STRONG></h1>
    
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="table-responsive">
                                                    <table class="table mt-4">
                                                       
                                                        <tbody>
                                                        <tr>
                                                           
                                                            <td>
                                                                <b><i class="text-primary">Missão {{$trimestre->ano}}</i> </b> <br>
                                                               {{$trimestre->missao}}
                                                            </td>

                                                            </tr>
                                                            <tr>

                                                            
                                                            <td>
                                                                <b><i class="text-primary">Visão {{$trimestre->ano}}</i></b> <br>
                                                               {{$trimestre->visao}}
                                                            </td>
                                                            </tr>
                                                            <tr>

                                                            <td>
                                                                <b><i class="text-primary">Valores {{$trimestre->ano}}</i></b> <br>
                                                               {{$trimestre->valores}}
                                                            </td>

                                                            </tr>
                                                           
                                                      
                                                    
                                                        </tbody>
                                                    </table>
                                                </div> <!-- end table-responsive-->
                                            </div> <!-- end col -->
                                        </div>
                                        <!-- end row -->
                                        <hr>  
                                        <div class="row mt-4">
                                            <div class="col-sm-1">
                                               
                                            </div> <!-- end col-->
            
                                            <div class="col-sm-10">
                                              
                                                <address>
                                                    
                                                    <p class="text-primary" style="text-align:center"><strong><small> MULTITEL -  Serviços de Telecomunicações, Lda</small></strong></p>
                                                    <p style="text-align:center"><strong><small>Rua Cristiano dos Santos, Nº 5-Bairro Miramar-Luanda-Angola</small> </strong></p>
                                                    <p style="text-align:center"><strong><small>Telef: +244 222 704 200 / 923 165 200 Fax: +244 222 337 137 COntribuiente n.º 5401127294</small> </strong></p>
                                                   
                                                    
                                                   
                                                </address>
                                            </div> <!-- end col-->
            
                                            <div class="col-sm-1">
                                               
                                            </div> <!-- end col-->
                                        </div> 

                                        <h1><STRONG>SEGUNDA  DIVISAO</STRONG></h1>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="clearfix pt-3">
                                                    <h6 class="text-muted">Notes:</h6>
                                                    <small>
                                                        All accounts are to be paid within 7 days from receipt of
                                                        invoice. To be paid by cheque or credit card or direct payment
                                                        online. If account is not paid within 7 days the credits details
                                                        supplied as confirmation of work undertaken will be charged the
                                                        agreed quoted fee noted above.
                                                    </small>
                                                </div>
                                            </div> <!-- end col -->
                                            <div class="col-sm-6">
                                                <div class="float-end mt-3 mt-sm-0">
                                                    <p><b>Sub-total:</b> <span class="float-end">$4120.00</span></p>
                                                    <p><b>VAT (12.5):</b> <span class="float-end">$515.00</span></p>
                                                    <h3>$4635.00 USD</h3>
                                                </div>
                                                <div class="clearfix"></div>
                                            </div> <!-- end col -->
                                        </div>
                                        <!-- end row-->
    
                                        <div class="d-print-none mt-4">
                                            <div class="text-end">
                                                <a href="javascript:window.print()" class="btn btn-primary"><i class="mdi mdi-printer"></i> Print</a>
                                                <a href="javascript: void(0);" class="btn btn-info">Submit</a>
                                            </div>
                                        </div>   
                                        <!-- end buttons -->

                                    
                            </div> <!-- end col-->
                        </div>
                        <!-- end row -->
                        
                    </div> <!-- container -->

                    @endif

@endforeach
               
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->