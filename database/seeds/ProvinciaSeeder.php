<?php

use Illuminate\Database\Seeder;

class ProvinciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('provincias')->insert(["provincia"=>"Bengo"]);
        DB::table('provincias')->insert(["provincia"=>"Benguela"]);
        DB::table('provincias')->insert(["provincia"=>"Bié"]);
        DB::table('provincias')->insert(["provincia"=>"Cabinda"]);
        DB::table('provincias')->insert(["provincia"=>"Cuando-Cubango"]);
        DB::table('provincias')->insert(["provincia"=>"Cuanza Norte"]);
        DB::table('provincias')->insert(["provincia"=>"Cuanza Sul"]);
        DB::table('provincias')->insert(["provincia"=>"Cunene"]);
        DB::table('provincias')->insert(["provincia"=>"Huambo"]);
        DB::table('provincias')->insert(["provincia"=>"Huíla"]);
        DB::table('provincias')->insert(["provincia"=>"Luanda"]);
        DB::table('provincias')->insert(["provincia"=>"Lunda Norte"]);
        DB::table('provincias')->insert(["provincia"=>"Lunda Sul"]);
        DB::table('provincias')->insert(["provincia"=>"Malanje"]);
        DB::table('provincias')->insert(["provincia"=>"Moxico"]);
        DB::table('provincias')->insert(["provincia"=>"Namibe"]);
        DB::table('provincias')->insert(["provincia"=>"Uíge"]);
        DB::table('provincias')->insert(["provincia"=>"Zaire"]);
    }
}
