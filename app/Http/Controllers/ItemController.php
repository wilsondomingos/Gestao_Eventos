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
        if(auth::user()->acesso_id ==1 || auth::user()->acesso_id ==2){
        $item = \App\item::all();
        //dd( $item);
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
    // Verifica se o usuário tem permissão
    if(auth::user()->acesso_id == 1 || auth::user()->acesso_id == 2){

        $data = $request->all();

        // Inicializa array para criar o item
        $item = [
            'nome_item' => $data['nome_bringuedo'],
            'quantidade' => $data['quantidade'] ?? 0,
            'preco_pacote' => $data['preco'] ?? 0.00, // recebe o preço
        ];

        // Verifica se foi enviado um arquivo de imagem
        if($request->hasFile('imagem')){
            $file = $request->file('imagem');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/brinquedos', $filename); // salva em storage/app/public/brinquedos
            $item['imagem'] = $filename; // adiciona o nome do arquivo ao array
        }

        // Cria o item no banco
        $createdItem = item::create($item);

        flash('Brinquedo registado com sucesso')->success();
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
 public function edit(Request $request, $id)
{
    // Verifica se o usuário tem permissão
    if (auth::user()->acesso_id == 1 || auth::user()->acesso_id == 2) {

        $item = \App\item::findOrFail($id);

        // Atualiza os campos básicos
        $item->nome_item = $request->nome_bringuedo;
        $item->quantidade = $request->quantidade;
        $item->preco_pacote = $request->preco;

        // Se houver uma nova imagem, faz upload
        if ($request->hasFile('imagem')) {
            $file = $request->file('imagem');

            // Gera um nome único para a imagem
            $filename = time() . '_' . $file->getClientOriginalName();

            // Salva na pasta storage/app/public/brinquedos
            $file->storeAs('public/brinquedos', $filename);

            // Se já existia uma imagem anterior, opcionalmente pode remover
            if ($item->imagem && \Storage::exists('public/brinquedos/' . $item->imagem)) {
                \Storage::delete('public/brinquedos/' . $item->imagem);
            }

            // Atualiza o campo imagem no banco
            $item->imagem = $filename;
        }

        $item->update();

        flash('Brinquedo atualizado com sucesso')->success();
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
