<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\acesso;
use Auth;
use DB;
use App\Http\Requests\requestPerfil;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    
    protected function utilizador(){

        if(auth::user()->acesso_id ==1){
            $user = \App\User::all();
            $acesso = \App\acesso::all();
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

    protected function perfil(){


        $user = DB::table('users')
        ->join('acessos', 'acessos.id', '=', 'users.acesso_id')
        ->where('users.id',auth::user()->id)
        ->select('users.id','users.name','users.email','acessos.nome_acesso')
        ->get();

        return view('admin.perfil', compact('user'));
    }

    public function editar_perfil(requestPerfil $request){
     
        if (Hash::check($request['senhaAntiga'], Auth::user()->password)){
           if ($request['senhanova'] !== $request['confirmarSenha']) {
               flash('Senhas são diferentes')->error();
               return redirect()->route('perfil');
           }if($request['senhanova'] == $request['confirmarSenha']){
               
               $data = $request->all();
               $user = \App\User::find(Auth::user()->id);
               
               $user->password = bcrypt($data['senhanova']);
               $user->update($data);
               flash('Senha alterada com sucesso')->success();
               return redirect()->route('perfil');
           }
         }else{
           flash('Senha Antiga está errada')->error();
           return redirect()->route('perfil');
         }
         
       }
}
