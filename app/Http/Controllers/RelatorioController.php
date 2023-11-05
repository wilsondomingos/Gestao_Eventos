<?php

namespace App\Http\Controllers;
use Auth;
use \DB;
use App\evento;
use Illuminate\Http\Request;

class RelatorioController extends Controller
{
    public function Relatorio(){
        if(auth::user()->acesso_id ==1){

/*
            $mes = date('m');
            $eventos = DB::table('eventos')
            ->whereRaw("MONTH(primeira_parcela)=?", array($mes)) 
            ->select('users.*', 'contacts.phone', 'orders.price')
            ->get();

            dd($vendas);
            */

        return view('admin.Relatorio.Relatorio');

    }
    return redirect()->route('/');
    }
}
