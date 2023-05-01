<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Acesso;
use Auth;
class UserController extends Controller
{
    
    protected function utilizador(){

        if(auth::user()->acesso_id ==1){
            $user = \App\User::all();
            $acesso = \App\Acesso::all();
            return view('admin.utilizador', compact('user','acesso'));
        }
        return redirect()->route('/');
        
    }

    protected function editar_utilizador(Request $request, $id){

        $user = \App\User::find($id);
        $user->name =$request->name;
        $user->email =$request->email;
        $user->acesso_id =$request->acesso_id;
        $user->update();
        flash('Utilizador Actualizado com sucesso')->success();
        return redirect()->back();
        

    }
}
