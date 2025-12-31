<?php

namespace App\Http\Controllers;

use App\evento;
use App\tipo;
use App\cliente;
use App\endereco;
use App\item;
use App\pacote;
use App\pacote_item;
use Auth;
use \DB;
use App\User;
use PDF;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tipo = \App\tipo::all();
        $cliente = \App\cliente::all();
        $pacote = \App\pacote::all();
        //$evento = \App\evento::where('id', '>', 0)->orderBy('created_at','DESC')->paginate(10);
        $user =  \App\User::all();
        $endereco = \App\endereco::all();
        $item = DB::table('items')
            ->leftJoin('pacote_items', 'items.id', '=', 'pacote_items.item_id')
            ->whereNull('pacote_items.pacote_id')
            ->select('items.*')
            ->get();

        $eventos = DB::table('eventos')
    ->leftJoin('clientes', 'clientes.id', '=', 'eventos.cliente_id')
    ->leftJoin('tipos', 'tipos.id', '=', 'eventos.tipo_id')
    ->leftJoin('users', 'users.id', '=', 'eventos.user_id')
    ->leftJoin('pacotes', 'pacotes.id', '=', 'eventos.pacote_id')
    ->leftJoin('enderecos', 'enderecos.id', '=', 'eventos.endereco_id')
    ->leftJoin('items', 'items.id', '=', 'eventos.item_id') // traz os itens
    ->select(
        'eventos.id as id_evento',
        'eventos.data_aluguer',
        'eventos.hora_aluguer',
        'eventos.data_entrega',
        'eventos.hora_entrega',
        'eventos.descricao',
        'eventos.estado',
        'eventos.primeira_parcela',
        'eventos.segunda_parcela',
        'eventos.quantidade_de_crianca',
        'eventos.nome_contemplado',
        'eventos.tema_evento',

        'tipos.id as id_tipo',
        'tipos.tipo_evento',

        'users.id as id_user',
        'users.name',

        'pacotes.id as id_pacote',
        'pacotes.nome_pacote',
        'pacotes.preco_pacote',

        'enderecos.id as id_endereco',
        'enderecos.casa_evento',
        'enderecos.bairro_evento',
        'enderecos.cidade_evento',

        'clientes.id as id_cliente',
        'clientes.nome_cliente',
        'clientes.email_cliente',
        'clientes.telefone_cliente',
        'clientes.bi_cliente',

        'items.id as id_item',
        'items.nome_item',
        'items.quantidade as quantidade_item',
        'items.preco_pacote as preco_item',
        'items.imagem as imagem_item'
    )
    ->orderBy('eventos.created_at', 'DESC')
    ->paginate(10);

       // dd($eventos);
       
        return view('eventos.eventos',compact('tipo','cliente','pacote','user','eventos','item'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
 public function create(Request $request)
{
  $request->validate([
    'Cliente' => 'required',
    'tipo_id' => 'required',
    'data_marcacao' => 'required|date',
    'hora_marcacao' => 'required',
    'data_entrega' => 'required|date',
    'hora_entrega' => 'required',
    'primeira_parcela' => 'required|numeric',
    // Validação especial: pacote ou brinquedo
    'Pacote' => 'nullable',
    'Brinquedos' => 'nullable|array',
], [
    'Cliente.required' => 'O cliente é obrigatório.',
    'tipo_id.required' => 'O tipo de evento é obrigatório.',
    'data_marcacao.required' => 'A data da marcação é obrigatória.',
    'hora_marcacao.required' => 'A hora da marcação é obrigatória.',
    'data_entrega.required' => 'A data de entrega é obrigatória.',
    'hora_entrega.required' => 'A hora de entrega é obrigatória.',
    'primeira_parcela.required' => 'A primeira parcela é obrigatória.',
]);

// Validar "Pacote ou Brinquedo"
if (empty($request->Pacote) && empty($request->Brinquedos)) {
    return redirect()->back()
        ->withInput()
        ->withErrors(['Pacote' => 'Selecione um Pacote ou pelo menos um Brinquedo.']);
}

    $data = $request->all();

    // Criar endereço
    $endereco = endereco::create([
        'casa_evento' => $data['Casa'],
        'bairro_evento' => $data['Bairro'],
        'cidade_evento' => $data['Cidade'],
    ]);

    $eventoData = [
        'data_aluguer' => $data['data_marcacao'],
        'hora_aluguer' => $data['hora_marcacao'],
        'data_entrega' => $data['data_entrega'],
        'hora_entrega' => $data['hora_entrega'],
        'descricao' => $data['descricao'] ?? null,
        'estado' => 1,
        'primeira_parcela' => $data['primeira_parcela'],
        'segunda_parcela' => $data['segunda_parcela'] ?? 0,
        'user_id' => auth()->user()->id,
        'cliente_id' => $data['Cliente'],
        'tipo_id' => $data['tipo_id'],
        'quantidade_de_crianca' => $data['qtdCrianca'],
        'nome_contemplado' => $data['Contemplado'],
        'tema_evento' => $data['tema_evento'],
        'endereco_id' => $endereco->id,
    ];

    // Se veio pacote
    if(!empty($data['Pacote'])) {
        $eventoData['pacote_id'] = $data['Pacote'];
    }

    // Se veio brinquedos
    if(!empty($data['Brinquedos'])) {
        $eventoData['item_id'] = implode(',', $data['Brinquedos']);
    }

    $evento = evento::create($eventoData);

    return redirect()->back()->with('success', 'Evento criado com sucesso!');
}


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function finalizar_eventos(Request $request, $id)
    {
        $data = $request->all();
        $evento = \App\evento::find($id);
        $evento->segunda_parcela = $data['segunda_parcela'];
        $evento->estado=2; 
        $evento->update($data);

        flash('Evento Finalizado com sucesso')->success();
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\evento  $evento
     * @return \Illuminate\Http\Response
     */
    public function show(evento $evento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\evento  $evento
     * @return \Illuminate\Http\Response
     */
    public function comprovativo($id)
    {

       $ev = DB::table('eventos')
    ->join('clientes', 'clientes.id', '=', 'eventos.cliente_id')
    ->join('endereco_clientes', 'endereco_clientes.id', '=', 'clientes.endereco_cliente_id')
    ->join('tipos', 'tipos.id', '=', 'eventos.tipo_id')
    ->join('users', 'users.id', '=', 'eventos.user_id')
    ->leftJoin('pacotes', 'pacotes.id', '=', 'eventos.pacote_id')
    ->leftJoin('enderecos', 'enderecos.id', '=', 'eventos.endereco_id')
    ->leftJoin('provincias', 'provincias.id', '=', 'endereco_clientes.provincia_id')
     ->leftJoin('items', 'items.id', '=', 'eventos.item_id') // traz os itens
    ->select(
        'eventos.id as id_evento',
        'eventos.data_aluguer',
        'eventos.hora_aluguer',
        'eventos.data_entrega',
        'eventos.hora_entrega',
        'eventos.descricao',
        'eventos.estado',
        'eventos.primeira_parcela',
        'eventos.segunda_parcela',
        'eventos.quantidade_de_crianca',
        'eventos.nome_contemplado',
        'eventos.tema_evento',
        'tipos.id as id_tipo',
        'tipos.tipo_evento',
        'users.id as id_user',
        'users.name',
        'pacotes.id as id_pacote',
        'pacotes.nome_pacote',
        'pacotes.preco_pacote',
        'enderecos.id as id_endereco',
        'enderecos.casa_evento as casa_endereco',
        'enderecos.bairro_evento as bairro_endereco',
        'enderecos.cidade_evento as cidade_endereco',
        'clientes.id as id_cliente',
        'clientes.nome_cliente',
        'clientes.email_cliente',
        'clientes.telefone_cliente',
        'clientes.bi_cliente',
        'clientes.nacionalidade_cliente',
      
        'clientes.Profissao_cliente',
        'endereco_clientes.id as id_endereco_cliente',
        'endereco_clientes.casa_cliente as casa_cliente',
        'endereco_clientes.rua_cliente',
        'endereco_clientes.cidade_cliente as cidade_cliente',
        'endereco_clientes.bairro_cliente as bairro_cliente',
        'provincias.id as provincia_id',
        'provincias.provincia',
         'items.id as id_item',
        'items.nome_item',
        'items.quantidade as quantidade_item',
        'items.preco_pacote as preco_item',
        'items.imagem as imagem_item'
    )
    ->where('eventos.id', '=', $id)
    ->first(); // aqui uso first porque é 1 evento

        //dd( $eventos);
        $tipo = \App\tipo::all();
        $cliente = \App\cliente::all();
        $pacote = \App\pacote::all();
        $evento = \App\evento::all();
        $user =  \App\User::all();
        $endereco = \App\endereco::all();
        $item = \App\item::all();
        $pacote_item = \App\pacote_item::all();
        
        //dd($eventos,$item,$pacote_item);


        $pdf=PDF::loadView('comprovativo',compact('ev','tipo','cliente','pacote','item','user','endereco','pacote_item'));
        $pdf->setPaper('a4','portrait');
        return $pdf->stream('comprovativo.pdf');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\evento  $evento
     * @return \Illuminate\Http\Response
     */
    public function contrato($id)
    {

        $eventos = DB::table('eventos')
    ->join('clientes', 'clientes.id', '=', 'eventos.cliente_id')
    ->join('endereco_clientes', 'endereco_clientes.id', '=', 'clientes.endereco_cliente_id')
    ->join('tipos', 'tipos.id', '=', 'eventos.tipo_id')
    ->join('users', 'users.id', '=', 'eventos.user_id')
    ->leftJoin('pacotes', 'pacotes.id', '=', 'eventos.pacote_id')
    ->leftJoin('enderecos', 'enderecos.id', '=', 'eventos.endereco_id')
    ->leftJoin('provincias', 'provincias.id', '=', 'endereco_clientes.provincia_id')
     ->leftJoin('items', 'items.id', '=', 'eventos.item_id') // traz os itens
    ->select(
        'eventos.id as id_evento',
        'eventos.data_aluguer',
        'eventos.hora_aluguer',
        'eventos.data_entrega',
        'eventos.hora_entrega',
        'eventos.descricao',
        'eventos.estado',
        'eventos.primeira_parcela',
        'eventos.segunda_parcela',
        'eventos.quantidade_de_crianca',
        'eventos.nome_contemplado',
        'eventos.tema_evento',
        'tipos.id as id_tipo',
        'tipos.tipo_evento',
        'users.id as id_user',
        'users.name',
        'pacotes.id as id_pacote',
        'pacotes.nome_pacote',
        'pacotes.preco_pacote',
        'enderecos.id as id_endereco',
        'enderecos.casa_evento as casa_endereco',
        'enderecos.bairro_evento as bairro_endereco',
        'enderecos.cidade_evento as cidade_endereco',
        'clientes.id as id_cliente',
        'clientes.nome_cliente',
        'clientes.email_cliente',
        'clientes.telefone_cliente',
        'clientes.bi_cliente',
        'clientes.nacionalidade_cliente',
      
        'clientes.Profissao_cliente',
        'endereco_clientes.id as id_endereco_cliente',
        'endereco_clientes.casa_cliente as casa_cliente',
        'endereco_clientes.rua_cliente',
        'endereco_clientes.cidade_cliente as cidade_cliente',
        'endereco_clientes.bairro_cliente as bairro_cliente',
        'provincias.id as provincia_id',
        'provincias.provincia',
         'items.id as id_item',
        'items.nome_item',
        'items.quantidade as quantidade_item',
        'items.preco_pacote as preco_item',
        'items.imagem as imagem_item'
    )
    ->where('eventos.id', '=', $id)
    ->first(); // aqui uso first porque é 1 evento
        //dd($eventos);
        $pdf=PDF::loadView('contrato',compact('eventos'));
        $pdf->setPaper('a4','portrait');
        return $pdf->stream('contrato.pdf');

        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\evento  $evento
     * @return \Illuminate\Http\Response
     */
    public function destroy(evento $evento)
    {
        //
    }
}
