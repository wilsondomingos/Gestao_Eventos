<?php

use Illuminate\Database\Seeder;

class SeederPacote_item extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('pacote_items')->insert(["item_id"=>1,"pacote_id"=>1]);
        DB::table('pacote_items')->insert(["item_id"=>2,"pacote_id"=>1]);
     
    }
}
