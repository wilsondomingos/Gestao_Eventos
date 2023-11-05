<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(acessoSeedr::class);
        $this->call(ProvinciaSeeder::class);
        $this->call(TipoSeeder::class);
        $this->call(UserSeeder::class);

        
        
    }
}
