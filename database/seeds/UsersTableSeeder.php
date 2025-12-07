<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\User::insert([
            [
                'username' 			=> 'admin',
                'nama'  			=> 'Admin',
                'no_telp' 			=> '081263022348',
                'password'		=> bcrypt('admin123'),
                'level'			=> 'admin',
                'created_at'      => \Carbon\Carbon::now(),
                'updated_at'      => \Carbon\Carbon::now()
            ],
            [
                'username' 			=> 'apoteker',
                'nama'  			=> 'Apoteker1',
                'no_telp' 			=> '081222333000',
                'password'		=> bcrypt('apoteker123'),
                'level'			=> 'apoteker',
                'created_at'      => \Carbon\Carbon::now(),
                'updated_at'      => \Carbon\Carbon::now()
            ],
            
        ]);
    }
}
