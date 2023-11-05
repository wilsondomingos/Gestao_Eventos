<?php

namespace App\Http\Controllers;
use Auth;
use App\item;
use Illuminate\Http\Request;
use App\Http\Requests\storeRequestBrinquedo;
use App\Http\Requests\updateRequestBrinquedo;
class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(auth::user()->acesso_id ==1){
        $item = \App\item::all();
        return view('admin.brinquedos', compact('item'));

    }
    return redirect()->route('/');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(storeRequestBrinquedo $request)
    {
        if(auth::user()->acesso_id ==1){
        $data = $request->all();
        $item=[
            'nome_item' => $data['nome_bringuedo'] ,
            'quantidade'=> $data['quantidade'] 
        ];
        $items=item::create($item);
        flash('Brinquedo Registado com sucesso')->success();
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
     * @param  \App\item  $item
     * @return \Illuminate\Http\Response
     */
    public function show(item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\item  $item
     * @return \Illuminate\Http\Response
     */
    public function edit(updateRequestBrinquedo $request, $id)
    {
        if(auth::user()->acesso_id ==1){
        $item = \App\item::find($id);
        $item->nome_item =$request->nome_bringuedo;
        $item->quantidade =$request->quantidade;
        $item->update();
        flash('Brinquedo Actualizado com sucesso')->success();
        return redirect()->back();
    }
    return redirect()->route('/');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\item  $item
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, item $item)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\item  $item
     * @return \Illuminate\Http\Response
     */
    public function destroy(item $item)
    {
        //
    }
}
