<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'id'=>1,
            'name' => 'Monitor 1',
            'email'=>'user1@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>2,
            'name' => 'Monitor 2',
            'email'=>'user2@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>3,
            'name' => 'Monitor 3',
            'email'=>'user3@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>4,
            'name' => 'Monitor 4',
            'email'=>'user4@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>5,
            'name' => 'Monitor 5',
            'email'=>'user5@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>6,
            'name' => 'Monitor 6',
            'email'=>'user6@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>7,
            'name' => 'Monitor 7',
            'email'=>'user7@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>8,
            'name' => 'Monitor 8',
            'email'=>'user8@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>9,
            'name' => 'Monitor 9',
            'email'=>'user9@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>10,
            'name' => 'Monitor 10',
            'email'=>'user10@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
        User::create([
            'id'=>11,
            'name' => 'Resultados',
            'email'=>'resultados@voto.com',
            'password'=>bcrypt('password'),
            'role'=>'1' //1 for Admin
        ]);
    }
}
