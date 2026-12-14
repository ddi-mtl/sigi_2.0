<?php

namespace App\Http\Controllers\API;



use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\solucao;
use App\Models\User;
use App\Models\Equipamento;
use App\Models\Equip;
use App\Models\Referenciamento;
use App\Models\Item;
use App\Models\Implementacao;
use App\Models\Plataforma;
use App\Models\Platform;
use setasign\Fpdi\Tcpdf\Fpdi;
use PDF;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProformaEmail;
use Illuminate\Support\Facades\Storage;

class AgroController extends Controller
{
    public function list(): JsonResponse
{
    // Obter todas as soluções
    $solucaos = Solucao::get();
    
    // Obter todos os gestores de uma vez (mais eficiente)
    $gestoresIds = $solucaos->pluck('gestor')->unique()->filter()->toArray();
    $gestores = User::whereIn('id', $gestoresIds)->get()->keyBy('id');
    
    foreach ($solucaos as $solucao) {
        $gestor = $gestores[$solucao->gestor] ?? null;
        $solucao['gestor_nome'] = $gestor ? $gestor->name : 'Gestor não encontrado';
        $solucao['gestor'] = $solucao->gestor; // Adiciona o ID do gestor explicitamente
    }

    return response()->json([
        'status' => true,
        'message' => 'Soluções listadas com sucesso!',
        'solucaos' => $solucaos,
        'gestores' => $gestores->values() // Envia também a lista de gestores para o front-end
    ]);
}
    public function show($id): JsonResponse
    {
        $servico = Solucao::find($id);
    
        if (!$servico) {
            return response()->json([
                'status' => false,
                'message' => 'Serviço não encontrado!'
            ], 404);
        }
    
       // Retrieve and calculate the equipment and platform prices
$equipamento = Equip::where('solucao', $id)->get();
$preco_equipamento = $equipamento->sum('margem_lucro');
$user = User::find($servico->gestor);

$plataforma = Platform::where('solucao', $id)->get();
$preco_plataforma = $plataforma->sum('total');

$implementacao = Implementacao::where('solucao', $id)->get();
$preco_implementacao = $implementacao->sum('total');

// Calcular subtotal, IVA e total corretamente
$subtotal = $preco_plataforma + $preco_equipamento + $preco_implementacao;
$iva = $subtotal * 0.14; // 14% de IVA
$total = $subtotal + $iva;

// Convert the model to an array and add the extra fields
$servico = $servico->toArray();
$servico['plataforma'] = number_format($preco_plataforma, 2, ',', '.');
$servico['equipamento'] = number_format($preco_equipamento, 2, ',', '.');
$servico['implementacao'] = number_format($preco_implementacao, 2, ',', '.');
$servico['subtotal'] = number_format($subtotal, 2, ',', '.');
$servico['iva'] = number_format($iva, 2, ',', '.');
$servico['total'] = number_format($total, 2, ',', '.');
$servico['gestor_nome'] = $user->name;


    
        return response()->json([
            'status' => true,
            'message' => 'Item de serviço encontrado!',
            'servico' => $servico
        ]);
    }
    
    
    
    
    // store 
    public function store(Request $request): JsonResponse
    {
       
        // Validação dos dados recebidos
        $validator = Validator::make($request->all(), [
            'nome_contacto' => 'required|string|max:255',
            'empresa' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefone' => 'required|string|max:20',
            'tipo' => 'required|string|max:100',
            'descricao' => 'required|string',
            'hectares'=>'required',
            
        ]);
        $gestor=User::where('name',$request->gestor)->first();
        $status='Nova';
        $descricao_status='Nova Solicitacao';
        $modalidade_suporte=0;
        
    
        // Verifica se a validação falhou
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
    
        // Inicia uma transação
        DB::beginTransaction();
        try {
            // Criando o array corretamente
            $dados = [
                'nome_contacto' => $request->nome_contacto,
                'empresa' => $request->empresa,
                'email' => $request->email,
                'telefone' => $request->telefone,
                'tipo' => $request->tipo,
                'descricao' => $request->descricao,
                'status' => $status,
                'descricao_status'=>$descricao_status,
                'hectares'=>$request->hectares,
                'proforma'=>'no',
                'gestor' => $gestor->id,
                'tempo_fidelizacao' => $request->fidelizacao,
                'modalidade_suporte' => $modalidade_suporte,
            ];
    
            // Criando a solução corretamente
            
            $solucao = Solucao::create($dados);
    
            DB::commit();
    
            return response()->json([
                'status' => true,
                'message' => 'Item criado com sucesso!',
                'solucao' => $solucao
            ], 201);
    
        } catch (Exception $e) {
            DB::rollBack();
    
            return response()->json([
                'status' => false,
                'message' => 'Erro ao criar solução',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update_servico(Request $request)
    {
        // Validação dos dados recebidos
        $validator = Validator::make($request->all(), [
            'servicoId' => 'required|exists:solucaos,id'
        ]);
    
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $servico = solucao::find($request->servicoId);
    
        // Inicia uma transação
        DB::beginTransaction();
        try {
            // Cria um array vazio para armazenar os campos a serem atualizados
            $dados = [];
    
            // Se o status for enviado, só pode atualizar status e descricao_status
            if ($request->filled('estado')) {
                $dados['status'] = $request->estado;
                $dados['descricao_status'] = $request->descricao;
            } else {
                // Atualizar outros campos apenas se o status não estiver presente
                $dados = array_filter([
                    'nome_contacto' => $request->nome_contacto,
                    'empresa' => $request->empresa,
                    'email' => $request->email,
                    'telefone' => $request->telefone,
                    'tipo' => $request->tipo,
                    'descricao' => $request->descricao,
                    'gestor' => $request->gestor,
                    'tempo_fidelizacao' => $request->fidelizacao,
                    'modalidade_suporte' => $request->modalidade_suporte
                ]);
            }
    
            // Atualiza apenas os campos presentes no array $dados
            if (!empty($dados)) {
                $servico->update($dados);
            }
    
            DB::commit();
    
            return response()->json([
                'status' => true,
                'message' => 'Serviço atualizado com sucesso!',
                'servico' => $servico
            ], 200);
    
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Erro ao atualizar o serviço.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    

    public function getEquipamentos()
    {
        $equipamentos = Equipamento::get();
        return response()->json($equipamentos);
    }

    public function getEquipamento($id)
    {
        $equipamento = Equipamento::find($id);
        return response()->json($equipamento);
    }

    public function getReferencia_equipamento($id)
    {
        $referencia = Referenciamento::where('equipamento',$id)->get();
       
    
        if (!$referencia) {
            return response()->json([
                'status' => false,
                'message' => 'Referencia não encontrado!'
            ], 404);
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Item de serviço encontrado!',
            'referencia' => $referencia
        ]);
    }

    public function getReferencia($id)
    {
        $referencia = Referenciamento::find($id);
       
    
        if (!$referencia) {
            return response()->json([
                'status' => false,
                'message' => 'Referencia não encontrado!'
            ], 404);
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Referencia encontrado!',
            'referencia' => $referencia
        ]);
    }

    
        // store Equipamento 
        public function store_equipamento(Request $request): JsonResponse
        {

            // Validação dos dados recebidos
            $validator = Validator::make($request->all(), [
                'servicoId' => 'required',
                'referencia' => 'required',
                'quantidade' => 'required',     
            ]); 

            $referencia=Referenciamento::find($request->referencia);
            $preco=$referencia->preco;
            $equipament=$referencia->equipamento;
            $verifica = Equip::where('solucao', $request->servicoId)
                ->where('equipamento', $request->referencia)
                ->first();


            if ($verifica)
            {
                return response()->json([
                    'status' => false,
                    'message' => 'Este Equipamento ja existe na solucao!',
                    'error' => $e->getMessage()
                ], 500);
            }

            // Verifica se a validação falhou
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }
        
            // Inicia uma transação
            DB::beginTransaction();
            try {
                // Criando o array corretamente
                $dados = [
                    'solucao' => $request->servicoId,
                    'equipamento' => $request->referencia,
                    'unidade' => $request->quantidade,
                    'margem_lucro'=> ($preco * $request->quantidade),
                    'descricao'=>'Campo não obrigatorio'
                ];
        
                // Adicionando o Equipamento a SOlucao corretamente
                
                $equipamento = Equip::create($dados);
        
                DB::commit();
        
                return response()->json([
                    'status' => true,
                    'message' => 'Equipamento Adicionado com sucesso!',
                    'equipamento' => $equipamento
                ], 201);
        
            } catch (Exception $e) {
                DB::rollBack();
        
                return response()->json([
                    'status' => false,
                    'message' => 'Erro ao adicionar equipamento a  solução',
                    'error' => $e->getMessage()
                ], 500);
            }
        }
 
        public function lista_equipamento($id)
    {
        $equips = Equip::where('solucao',$id)->get();

        $equipamentos [] = [];

       foreach($equips as $equip)
       {
        $unidade=$equip->unidade;
        $total=$equip->margem_lucro;
        $identificador=$equip->id;

        $referencias=Referenciamento::where('id',$equip->equipamento)->get();


        foreach($referencias as $referencia)
        {
            $preco=$referencia->preco;
            $referenciaa=$referencia->referencia;
            
            $descricao=$referencia->descricao;

            $equipps=Equipamento::where('id',$referencia->equipamento)->get();

            foreach($equipps as $equipp)
            {
                $nome=$equipp->nome;

                $equipamentos[]=[
                    'tipo'=>$nome,
                    'referencia'=>$referenciaa,
                    'preco'=>$preco,
                    'quantidade'=>$unidade,
                    'total'=>$total,
                    'descricao'=>$descricao,
                    'id'=>$identificador
                ];

            }

           
        }
        

       
       }
    
        if (!$equipamentos) {
            return response()->json([
                'status' => false,
                'message' => 'Sem equipamentos na Solução!'
            ], 404);
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Item de serviço encontrado!',
            'equipamentos' => $equipamentos
        ]);
    }


    public function update_equipamento(Request $request)
    
    {
         // Validação dos dados recebidos
         $validator = Validator::make($request->all(), [
            'id' => 'required',
            'quantidade' => 'required',
            'servicoId' => 'required'
        ]);

        $equip=Equip::where('id',$request->id)->first();
        $referencia =Referenciamento::where ('id',$equip->equipamento)->first();

      

        

        // Verifica se a validação falhou
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Inicia uma transação
        DB::beginTransaction();
        try {
            // Criando o array corretamente
            $dados = [
                'unidade' => $request->quantidade,
                'margem_lucro'=> ($referencia->preco * $request->quantidade)
            ];
            // Adicionando o Equipamento a SOlucao corretamente  
            $equipamento=$equip->update($dados);
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Equipamento actualizado com sucesso!',
                'equipamento' => $equipamento
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Erro ao actualizar equipamento a  solução',
                'equip'=>$equip,
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function delete_equipamento($id)
    
    {
       

        $equipamento=Equip::where('id',$id)->first();

        // Inicia uma transação
        DB::beginTransaction();
        try {
            
            $equipamento->delete();
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Equipamento deletado com sucesso!'
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Erro ao deletar equipamento a  solução',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //// CRUD sobre ITEMS de IMPLEMENTACAO// 
    public function getItems()
    {
        $items = Item::get();
        return response()->json($items);
    }

    public function getItem($id)
    {
        $item = Item::find($id);
       
    
        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'item de implementacao não encontrado!'
            ], 404);
        }
    
        return response()->json([
            'status' => true,
            'message' => 'item de implementacao encontrado!',
            'item' => $item
        ]);
    }

    // store Equipamento 
    public function store_item(Request $request): JsonResponse
    {

        // Validação dos dados recebidos
        $validator = Validator::make($request->all(), [
            'servicoId' => 'required',
            'item' => 'required',
            'quantidade' => 'required',     
        ]); 

        $item=Item::find($request->item);
        $preco=$item->preco;
        $verifica = Implementacao::where('solucao', $request->servicoId)
            ->where('item', $request->item)
            ->first();


        if ($verifica)
        {
            return response()->json([
                'status' => false,
                'message' => 'Este Item ja existe na solucao!',
                'error' => $e->getMessage()
            ], 500);
        }

        // Verifica se a validação falhou
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
    
        // Inicia uma transação
        DB::beginTransaction();
        try {
            // Criando o array corretamente
            $dados = [
                'solucao' => $request->servicoId,
                'item' => $request->item,
                'duracao' => $request->quantidade,
                'total'=> ($preco * $request->quantidade),
            ];
    
            // Adicionando o Equipamento a SOlucao corretamente
            
            $implementacao = Implementacao::create($dados);
    
            DB::commit();
    
            return response()->json([
                'status' => true,
                'message' => 'Implementacao Adicionado com sucesso!',
                'implementacao' => $implementacao
            ], 201);
    
        } catch (Exception $e) {
            DB::rollBack();
    
            return response()->json([
                'status' => false,
                'message' => 'Erro ao adicionar implementacao a  solução',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function lista_item($id)
    {
        $implementacaos = Implementacao::where('solucao', $id)->get();
    
        $items = []; 
    
        foreach ($implementacaos as $implementacao) {
            $unidade = $implementacao->duracao;
            $total = $implementacao->total;
            $identificador = $implementacao->id;
    
            $todos_items = Item::where('id', $implementacao->item)->get();
    
            foreach ($todos_items as $cada_item) {
                $preco = $cada_item->preco;
                $nome = $cada_item->item;
                $descricao = $cada_item->descricao;
    
                $items[] = [
                    'item' => $nome,
                    'preco' => $preco,
                    'quantidade' => $unidade,
                    'total' => $total,
                    'descricao' => $descricao,
                    'id' => $identificador
                ];
            }
        }
    
        // ✅ Proper check for empty array
        if (empty($items)) {
            return response()->json([
                'status' => false,
                'message' => 'Sem items de implementacao na Solução!'
            ], 404);
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Item de serviço encontrado!',
            'items' => $items
        ]);
    }

    public function delete_item($id)
    
    {
       

        $item=Implementacao::where('id',$id)->first();

        // Inicia uma transação
        DB::beginTransaction();
        try {
            
            $item->delete();
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Item deletado com sucesso!'
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Erro ao deletar itemo a  solução',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update_item(Request $request)
    
    {
         // Validação dos dados recebidos
         $validator = Validator::make($request->all(), [
            'id' => 'required',
            'quantidade' => 'required',
            'servicoId' => 'required'
        ]);

        $implementacao=Implementacao::where('id',$request->id)->first();
        $it =Item::where ('id',$implementacao->item)->first();

      

        

        // Verifica se a validação falhou
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        // Inicia uma transação
        DB::beginTransaction();
        try {
            // Criando o array corretamente
            $dados = [
                'duracao' => $request->quantidade,
                'total'=> ($it->preco * $request->quantidade)
            ];
            // Adicionando o Equipamento a SOlucao corretamente  
            $item=$implementacao->update($dados);
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Item actualizado com sucesso!',
                'equipamento' => $item
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Erro ao actualizar equipamento a  solução',
                'item'=>$item,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //// CRUD sobre PLATAFORMAS// 
    public function getPlataformas()
    {
        $plataformas = Plataforma::get();
        return response()->json($plataformas);
    }

    public function getPlataforma($id, $solucao)
    {
        $plataforma = Plataforma::find($id);
        $solucao = Solucao::find($solucao);
    
        if (!$plataforma) {
            return response()->json([
                'status' => false,
                'message' => 'Plataforma de implementação não encontrada!'
            ], 404);
        }
    
        if (!$solucao) {
            return response()->json([
                'status' => false,
                'message' => 'Solução não encontrada!'
            ], 404);
        }
    
        // Add fidelizacao to platform data
        $plataforma->fidelizacao = $solucao->tempo_fidelizacao;
    
        return response()->json([
            'status' => true,
            'message' => 'Plataforma de implementação encontrada!',
            'plataforma' => $plataforma
        ]);
    }
    

     // store Plataforma
     public function store_plataforma(Request $request): JsonResponse
     {
         // Validação dos dados recebidos
         $validator = Validator::make($request->all(), [
             'servicoId' => 'required',
             'plataforma' => 'required',   
         ]);
     
         if ($validator->fails()) {
             return response()->json($validator->errors(), 422);
         }
     
         $plataforma = Plataforma::find($request->plataforma);
         $solucao = Solucao::find($request->servicoId);
         
         if (!$plataforma || !$solucao) {
             return response()->json([
                 'status' => false,
                 'message' => 'Plataforma ou solução não encontrada'
             ], 404);
         }
     
         $fidelizacao = $solucao->tempo_fidelizacao;
         $preco = $plataforma->preco;
     
         // Verifica se já existe a combinação de plataforma e solução
         $verifica = Platform::where('solucao', $request->servicoId)
             ->where('plataforma', $request->plataforma)
             ->first();
     
         if ($verifica) {
             return response()->json([
                 'status' => false,
                 'message' => 'Esta plataforma já existe na solução!'
             ], 400); // Status 400 para erro de validação
         }
     
         // Inicia uma transação
         DB::beginTransaction();
         try {
             $dados = [
                 'solucao' => $request->servicoId,
                 'plataforma' => $request->plataforma,
                 'fidelizacao' => $fidelizacao,
                 'total' => ($preco * $fidelizacao),
             ];
     
             // Cria o registro
             $platform = Platform::create($dados);
     
             DB::commit();
     
             return response()->json([
                 'status' => true,
                 'message' => 'Implementação adicionada com sucesso!',
                 'platform' => $platform
             ], 201);
     
         } catch (Exception $e) {
             DB::rollBack();
     
             return response()->json([
                 'status' => false,
                 'message' => 'Erro ao adicionar plataforma à solução',
                 'error' => $e->getMessage()
             ], 500);
         }
     }


     public function lista_plataforma($id)
    {
        $platforms = Platform::where('solucao', $id)->get();
        $solucao=solucao::find($id);
        $fidelizacao=$solucao->tempo_fidelizacao;
    
        $plataformas = []; 
    
        foreach ($platforms as $platform) {
            $total = $platform->total;
            $identificador =$platform->id;
    
            $platafors = Plataforma::where('id', $platform->plataforma)->get();
    
            foreach ($platafors as $platafor) {
                $nome = $platafor->nome;
                $descricao = $platafor->descricao;
                $preco = $platafor->preco;
    
                $plataformas[] = [
                    'plataforma' => $nome,
                    'preco' => $preco,
                    'fidelizacao' => $fidelizacao,
                    'total' => $total,
                    'descricao' => $descricao,
                    'id' => $identificador
                ];
            }
        }
    
        // ✅ Proper check for empty array
        if (empty($plataformas)) {
            return response()->json([
                'status' => false,
                'message' => 'Sem items de implementacao na Solução!'
            ], 404);
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Plataforma de serviço encontrado!',
            'plataformas' => $plataformas
        ]);
    }

    public function delete_plataforma($id)
    
    {
       

        $plataforma=Platform::where('id',$id)->first();

        // Inicia uma transação
        DB::beginTransaction();
        try {
            
            $plataforma->delete();
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Plataforma deletado com sucesso!'
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Erro ao deletar plataforma a  solução',
                'error' => $e->getMessage()
            ], 500);
        }
    }
       //gerar pdf 

       public function gerarProforma($id)
       {
           $servico = Solucao::find($id);
           $user = User::find($servico->gestor);
           $gestor = $user->name;
       
           if (!$servico) {
               return response()->json([
                   'status' => false,
                   'message' => 'Serviço não encontrado!'
               ], 404);
           }
       
           // ✅ Carregar equipamentos com dados de referência
           $equipamentos = Equip::where('solucao', $id)->get()->map(function ($equipamento) {
               $referencia = Referenciamento::find($equipamento->equipamento);
               $equipamento->nome = $referencia->referencia ?? 'N/A';
               $equipamento->preco = $referencia->preco ?? 0;
               $equipamento->unidade = $equipamento->unidade ?? 0;
               $equipamento->descricao = $referencia->descricao ?? 'N/A';
               return $equipamento;
           });
       
           // ✅ Calcular o preço total dos equipamentos (usando margem de lucro)
           $preco_equipamento = $equipamentos->sum('margem_lucro');
       
           // ✅ Carregar plataformas
           $plataformas = Platform::where('solucao', $id)->get()->map(function ($plataforma){

            $plat=Plataforma::find($plataforma->plataforma);
            $plataforma->plataforma = $plat->nome ?? 'N/A';
            $plataforma->descricao = $plat->descricao ?? 'N/A';
            $plataforma->preco = $plat->preco ?? 'N/A';
            $plataforma->tipo = $plat->tipo ?? 'N/A';
            $plataforma->total = $plataforma->total ?? 'N/A';
            $plataforma->fidelizacao = $plataforma->fidelizacao ?? 'N/A';
            return $plataforma;
           });

           $preco_plataforma = $plataformas->sum('total');
       
           // ✅ Carregar implementações
           $implementacaos = Implementacao::where('solucao', $id)->get()->map(function ($implementacao){
            $item = Item::find($implementacao->item);
            $implementacao->item = $item->item ?? 'N/A';
            $implementacao->duracao = $implementacao->duracao ?? 'N/A';
            $implementacao->tipo_duracao = $item->tipo_duracao ?? 'N/A';
            $implementacao->preco = $item->preco ?? 'N/A';
            $implementacao->total = $implementacao->total ?? 'N/A';
            $implementacao->descricao = $item->descricao ?? 'N/A';
            return $implementacao;
           });
           $preco_implementacao = $implementacaos->sum('total');
       
           // ✅ Calcular totais
           $subtotal = $preco_plataforma + $preco_equipamento + $preco_implementacao;
           $iva = $subtotal * 0.14;
           $total = $subtotal + $iva;
       
           $dados = [
               'servico' => [
                   'nome_contacto' => $servico->nome_contacto,
                   'empresa' => $servico->epresa,
                   'envio' => $servico->updated_at,
                   'descricao' => $servico->descricao,
                   'servico' => $servico->id,
                   'plataforma' => number_format($preco_plataforma, 2, ',', '.'),
                   'equipamento' => number_format($preco_equipamento, 2, ',', '.'),
                   'implementacao' => number_format($preco_implementacao, 2, ',', '.'),
                   'subtotal' => number_format($subtotal, 2, ',', '.'),
                   'iva' => number_format($iva, 2, ',', '.'),
                   'total' => number_format($total, 2, ',', '.'),
                   'gestor_nome' => $user->name
               ],
               'equipamentos' => $equipamentos,
               'plataformas' => $plataformas,
               'implementacaos' => $implementacaos,
           ];
       
           // ✅ Gerar o PDF
           $proforma = PDF::loadView('pdf.proforma', ['dados' => $dados]);
       
           // ✅ Nome do arquivo
           $filename = 'proforma_' . time() . '.pdf';
       
           // ✅ Salvar no storage
           $path = 'assets/images/users/' . $filename;
           Storage::put($path, $proforma->output());
       
           // ✅ Salvar no banco
           $servico->update(['proforma' => $filename]);
       
           // ✅ Retorna o PDF como file
           return response()->file(storage_path('app/' . $path));
       }
       
       

       
       
    
}

