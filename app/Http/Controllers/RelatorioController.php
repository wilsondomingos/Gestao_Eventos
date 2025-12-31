<?php

namespace App\Http\Controllers;
use Auth;
use \DB;
use App\evento;
use PDF;
use Illuminate\Http\Request;

class RelatorioController extends Controller
{
 public function Relatorio() {
    if(auth::user()->acesso_id == 1 || auth::user()->acesso_id == 2){

        $mesAtual = date('m');
        $anoAtual = date('Y');

        // Total Valor Mensal (soma primeira_parcela do mês atual)
        $totalValorMensal = DB::table('eventos')
            ->whereMonth('created_at', $mesAtual)
            ->whereYear('created_at', $anoAtual)
            ->sum('primeira_parcela');

        // Total Valor Anual (soma primeira_parcela do ano atual)
        $totalValorAnual = DB::table('eventos')
            ->whereYear('created_at', $anoAtual)
            ->sum('primeira_parcela');

        // Total de Eventos
        $totalEventos = DB::table('eventos')->count();

        // Total de Clientes
        $totalClientes = DB::table('clientes')->count();

        // Passar para a view


   $eventos = DB::table('eventos')
    ->join('tipos', 'eventos.tipo_id', '=', 'tipos.id')
    ->select('tipos.tipo_evento', 'eventos.id', 'eventos.descricao')
    ->whereNotNull('eventos.tipo_id') // garante que só pega eventos com tipo
    ->get();


  

    $clientes = DB::table('clientes')->select('id', 'nome_cliente')->get();
    $pacotes = DB::table('pacotes')->select('id', 'nome_pacote')->get();

    // Query base para os resultados filtrados
    $query = DB::table('eventos')
        ->leftJoin('clientes', 'eventos.cliente_id', '=', 'clientes.id')
        ->leftJoin('pacotes', 'eventos.pacote_id', '=', 'pacotes.id')
        ->select(
            'eventos.*',
            'clientes.nome_cliente',
            'pacotes.nome_pacote'
        );

 

    // Pega os resultados
    $eventosFiltrados = $query->get();
        return view('admin.Relatorio.Relatorio', compact(
            'totalValorMensal',
            'totalValorAnual',
            'totalEventos',
            'totalClientes','eventos', 'clientes', 'pacotes', 'eventosFiltrados'
        ));
    }

    return redirect()->route('/');
}



public function relatorioFiltrar(Request $request) {
   $query = DB::table('eventos')
        ->join('clientes', 'eventos.cliente_id', '=', 'clientes.id')
        ->join('pacotes', 'eventos.pacote_id', '=', 'pacotes.id')
        ->select('eventos.*', 'clientes.nome_cliente', 'pacotes.nome_pacote');

    if ($request->filled('evento_id')) {
        $query->where('eventos.id', $request->evento_id);
    }

    if ($request->filled('cliente_id')) {
        $query->where('clientes.id', $request->cliente_id);
    }

    if ($request->filled('pacote_id')) {
        $query->where('pacotes.id', $request->pacote_id);
    }

    if ($request->filled('data')) {
        $query->whereDate('eventos.data_aluguer', $request->data);
    }

    $eventosFiltrados = $query->get();

    // Gerar PDF
   $pdf = PDF::loadView('Relatorio', compact('eventosFiltrados'));


    // Download do PDF
    return $pdf->download('Relatorio_Eventos.pdf');   // return view('admin.Relatorio.Relatorio', compact('eventosFiltrados', 'clientes', 'pacotes', 'eventos'));
}


}
