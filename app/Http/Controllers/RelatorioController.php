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


            $mes = date('m');
           /*
            $eventos = DB::table('eventos')
            
            ->select('SUM(eventos.primeira_parcela)')
            ->whereRaw("eventos.created_at", date('Y-m-d')) 
            ->get();

          
            

     $eventos =  DB::select(DB::raw("        
            Select SUM(E.primeira_parcela) 
             from eventos E
             GROUP BY E.id
       "));
*/


       $eventos = DB::select()
           
              ->selectRaw('SUM(Disciplina.CargaHoraria) AS CargaHorariaTotal, Curso.NomeCurso, Curso.CursoId, Area.Imagem')
              ->groupBy('Curso.CursoId')
              ->get();


       dd($eventos);
        return view('admin.Relatorio.Relatorio');

    }
    return redirect()->route('/');
    }
}
