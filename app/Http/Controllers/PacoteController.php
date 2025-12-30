<?php

namespace App\Http\Controllers;
use App\item;
use App\pacote;
use App\pacote_item;
use \DB;
use Auth;
use Illuminate\Http\Request;
use App\Http\Requests\storeRequestPacote;
use App\Http\Requests\updateRequestPacote;
class PacoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(auth::user()->acesso_id ==1 || auth::user()->acesso_id ==2){
        $item = \App\item::all();
        $Pacote_item = \App\pacote_item::all();
        $Pacotes = \App\pacote::all();
        return view('admin.pacotes', compact('item','Pacote_item','Pacotes'));
    }
    return redirect()->route('/');
     
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(storeRequestPacote $request)
    {

        if(auth::user()->acesso_id ==1 || auth::user()->acesso_id ==2){
        $data = $request->all();

        //dd($data);
        $pacote=[
            'nome_pacote' => $data['nome_pacote_bringuedo'],
            'preco_pacote' => $data['preco_pacote_bringuedo'] 
            
        ];
       
        $pacotes=pacote::create($pacote);
        $pacotes->item()->sync($data['Brinquedos']);

        flash('Pacode de Brinquedo Registado com sucesso')->success();
        return redirect()->back();
    }
    return redirect()->route('/');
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
     * @param  \App\pacote  $pacote
     * @return \Illuminate\Http\Response
     */
    public function show(pacote $pacote)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\pacote  $pacote
     * @return \Illuminate\Http\Response
     */
    public function edit(updateRequestPacote $request, $id)
    {
        if(auth::user()->acesso_id ==1 || auth::user()->acesso_id ==2){
        $data = $request->all();
        $Pacote = \App\pacote::find($id);
       
        $Pacote->nome_pacote=$data['nome_pacote_bringuedo'];
        $Pacote->preco_pacote=$data['preco_pacote_bringuedo'];

    
        $Pacote->update($data);
       
         $Pacote->item()->sync($data['Brinquedos']);
        flash('Pacote de Brinquedo Actualizado com sucesso')->success();
        //return redirect()->back();
        return redirect()->route('pacote');
    }
    return redirect()->route('/');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\pacote  $pacote
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, pacote $pacote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\pacote  $pacote
     * @return \Illuminate\Http\Response
     */
    public function destroy(pacote $pacote)
    {
        //
    }
}
