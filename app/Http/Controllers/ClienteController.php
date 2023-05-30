<?php

namespace App\Http\Controllers;
use App\Http\Requests\storeRequestCliente;
use App\Http\Requests\updateRequestCliente;
use App\cliente;
use App\provincia;
use App\endereco_cliente;
use Illuminate\Http\Request;
use \DB;
class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $provincia = \App\provincia::all();
        $Cliente = DB::table('clientes')
       
        ->join('endereco_clientes', 'endereco_clientes.id', '=', 'clientes.endereco_cliente_id')
        ->join('provincias', 'provincias.id', '=', 'endereco_clientes.provincia_id')
        ->select('clientes.id',
                 'clientes.nome_cliente',
                 'clientes.email_cliente',
                 'clientes.telefone_cliente',
                 'clientes.bi_cliente',

                 'clientes.nacionalidade_cliente',
                 'clientes.estado_civil_cliente',
                 'clientes.Profissao_cliente',
               

                 'provincias.id as provincia_id',
                 'provincias.provincia',
                 'endereco_clientes.*'
               
                
                )
         ->orderBy('clientes.created_at','DESC')
        ->paginate(10);
       
        return view('eventos.clientes',compact('Cliente','provincia'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(storeRequestCliente $request)
    {
         $data = $request->all();

         $endereco=[
            
            'casa_cliente' => $data['Casa'],
            'rua_cliente' => $data['rua'],
            'bairro_cliente' => $data['Bairro'],
            'cidade_cliente' => $data['Cidade'],
            'provincia_id' => $data['provincia_id'],
            
        ];
       
        $endereco_clientes=endereco_cliente::create($endereco);

        $cliente=[
            'nome_cliente' => $data['name'],
            'email_cliente' => $data['email'],
            'telefone_cliente' => $data['Telefone'],
            'bi_cliente' => $data['bi'] ,

            'nacionalidade_cliente' => $data['nacionalidade'] ,
            'estado_civil_cliente' => $data['estado_civil'] ,
            'Profissao_cliente' => $data['profissao'] ,
            'endereco_cliente_id' =>  $endereco_clientes->id ,
            
        ];
       
        $clientes=cliente::create($cliente);
        flash('Cliente Registado com sucesso')->success();
        return redirect()->back();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function show(cliente $cliente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function edit(storeRequestCliente $request, $id)
    {
        $data = $request->all();
        $clientes=cliente::find($id);
        $clientes->nome_cliente=$data['name'];
        $clientes->email_cliente=$data['email'];
        $clientes->telefone_cliente=$data['Telefone'];
        $clientes->Profissao_cliente=$data['profissao'];

        $clientes->nacionalidade_cliente=$data['nacionalidade'];
        $clientes->estado_civil_cliente=$data['estado_civil'];
        $clientes->bi_cliente=$data['bi'];
        $clientes->update($data);


        $endereco_cliente=endereco_cliente::find($clientes->endereco_cliente_id);
        $endereco_cliente->casa_cliente=$data['Casa'];
        $endereco_cliente->rua_cliente=$data['rua'];
        $endereco_cliente->bairro_cliente=$data['Bairro'];
        $endereco_cliente->cidade_cliente=$data['Cidade'];
        $endereco_cliente->provincia_id=$data['provincia_id'];
        $endereco_cliente->update($data);

       
       
    
        
       
       flash('Cliente Actualizado com sucesso')->success();
       return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, cliente $cliente)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\cliente  $cliente
     * @return \Illuminate\Http\Response
     */
    public function destroy(cliente $cliente)
    {
        //
    }
}
