<?php

use Illuminate\Database\Seeder;

class AcessoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('acessos')->insert(["nome_acesso"=>"Admin"]);
        DB::table('acessos')->insert(["nome_acesso"=>"Normal"]);
    }
}
