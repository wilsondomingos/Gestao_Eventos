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

        $eventos = DB::table('eventos')
        ->join('clientes', 'clientes.id', '=', 'eventos.cliente_id')
        ->join('tipos', 'tipos.id', '=', 'eventos.tipo_id')
        ->join('users', 'users.id', '=', 'eventos.user_id')
        ->join('pacotes', 'pacotes.id', '=', 'eventos.pacote_id')
        ->join('enderecos', 'enderecos.id', '=', 'eventos.endereco_id')
        
        ->select('eventos.id as id_evento',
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



                 'clientes.id',
                 'clientes.nome_cliente',
                 'clientes.email_cliente',
                 'clientes.telefone_cliente',
                 'clientes.bi_cliente',
                )
       
                ->orderBy('eventos.created_at','DESC')
                ->paginate(10);

       // dd($eventos);
       
        return view('eventos.eventos',compact('tipo','cliente','pacote','user','eventos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data = $request->all();

         $endereco=[
            'casa_evento' => $data['Casa'],
            'bairro_evento' => $data['Bairro'],
            'cidade_evento' => $data['Cidade'] 
            
        ];
       
        $endereco=endereco::create($endereco);

        $evento=[
            'data_aluguer' => $data['data_marcacao'],
            'hora_aluguer' => $data['hora_marcacao'],
            'data_entrega' => $data['data_entrega'],
            'hora_entrega' => $data['hora_entrega'] ,
           
            'descricao' => $data['descricao'] ,
            'estado' => 1 ,
            'primeira_parcela' => $data['primeira_parcela'] ,
            'segunda_parcela' => 0,
            'user_id' => auth::user()->id ,
            'pacote_id' => $data['Pacote'] ,
            'cliente_id' => $data['Cliente'] ,
            'tipo_id' => $data['tipo_id'] ,

            'quantidade_de_crianca' => $data['qtdCrianca'] ,
            'nome_contemplado' => $data['Contemplado'] ,
            'tema_evento' => $data['tema_evento'] ,

             'endereco_id' =>  $endereco->id ,
            
        ];
       

        
      


        $evento=evento::create($evento);
        flash('Evento Registado com sucesso')->success();
        return redirect()->back();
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
        $eventos = DB::table('eventos')
        ->join('clientes', 'clientes.id', '=', 'eventos.cliente_id')
        ->join('endereco_clientes', 'endereco_clientes.id', '=', 'clientes.endereco_cliente_id')
        ->join('tipos', 'tipos.id', '=', 'eventos.tipo_id')
        ->join('users', 'users.id', '=', 'eventos.user_id')
        ->join('pacotes', 'pacotes.id', '=', 'eventos.pacote_id')
        ->join('enderecos', 'enderecos.id', '=', 'eventos.endereco_id')
        
        ->select('eventos.id as id_evento',
                 'eventos.data_aluguer',
                 'eventos.hora_aluguer',
                 'eventos.data_entrega',
                 'eventos.descricao',
                 'eventos.estado',
                 'eventos.primeira_parcela',
                 'eventos.segunda_parcela',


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



                 'clientes.id',
                 'clientes.nome_cliente',
                 'clientes.email_cliente',
                 'clientes.telefone_cliente',
                 'clientes.bi_cliente',

                 'endereco_clientes.id as id_endereco_clientes',
                 'endereco_clientes.casa_cliente',
                 'endereco_clientes.cidade_cliente',
                 'endereco_clientes.bairro_cliente',
                )
         ->where('eventos.id','=',$id)
        ->get();
        $tipo = \App\tipo::all();
        $cliente = \App\cliente::all();
        $pacote = \App\pacote::all();
        $evento = \App\evento::all();
        $user =  \App\User::all();
        $endereco = \App\endereco::all();
        $item = \App\item::all();
        $pacote_item = \App\pacote_item::all();
        
        //dd($eventos,$item,$pacote_item);


        $pdf=PDF::loadView('comprovativo',compact('eventos','tipo','cliente','pacote','item','user','endereco','pacote_item'));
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
        ->join('pacotes', 'pacotes.id', '=', 'eventos.pacote_id')
        ->join('enderecos', 'enderecos.id', '=', 'eventos.endereco_id')
        ->join('provincias', 'provincias.id', '=', 'endereco_clientes.provincia_id')
        
        ->select('eventos.id as id_evento',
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



                 'clientes.id',
                 'clientes.nome_cliente',
                 'clientes.email_cliente',
                 'clientes.telefone_cliente',
                 'clientes.bi_cliente',
                 'clientes.nacionalidade_cliente',
                 'clientes.estado_civil_cliente',
                 'clientes.Profissao_cliente',

                 'endereco_clientes.id as id_endereco_clientes',
                 'endereco_clientes.casa_cliente',
                 'endereco_clientes.rua_cliente',
                 'endereco_clientes.cidade_cliente',
                 'endereco_clientes.bairro_cliente',

                 
                 
                
               

                 'provincias.id as provincia_id',
                 'provincias.provincia',
                )
         ->where('eventos.id','=',$id)
        ->get();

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
