<?php

use Illuminate\Database\Seeder;

class TipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tipos')->insert(["tipo_evento"=>"Aniversário"]);
        DB::table('tipos')->insert(["tipo_evento"=>"Baptismo"]);
        DB::table('tipos')->insert(["tipo_evento"=>"Parque de Diversão"]);
        DB::table('tipos')->insert(["tipo_evento"=>"Colônia de Férias"]);
        DB::table('tipos')->insert(["tipo_evento"=>"Gincana"]);
        DB::table('tipos')->insert(["tipo_evento"=>"Torneio Desportivo"]);
        DB::table('tipos')->insert(["tipo_evento"=>"Oficinas"]);
        DB::table('tipos')->insert(["tipo_evento"=>"Festa"]);
        DB::table('tipos')->insert(["tipo_evento"=>"Outro"]);
       
    }
}
