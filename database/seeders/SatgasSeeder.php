<?php

     namespace Database\Seeders;

     use Illuminate\Database\Seeder;
     use App\Models\User;
     use App\Models\Satgas;
     use Illuminate\Support\Facades\Hash;

     class SatgasSeeder extends Seeder
     {
         public function run(): void
         {
             // ===============================
             // SATGAS 1
             // ===============================
             $user1 = User::firstOrCreate([
                 'email' => 'surianto@gmail.com',
             ], [
                 'name' => 'Surianto Sitepu',
                 'password' => Hash::make('password123'),
                 'role' => 'satgas',
             ]);

             Satgas::firstOrCreate([
                 'user_id' => $user1->id,
             ], [
                 'nama' => 'Surianto Sitepu',
                 'email' => 'surianto@gmail.com',
                 'no_wa' => '08123456789',
                 'jabatan' => 'WD III',
                 'penanganan' => 'Bullying',
             ]);

             // ===============================
             // SATGAS 2
             // ===============================
             $user2 = User::firstOrCreate([
                 'email' => 'indra@gmail.com',
             ], [
                 'name' => 'Indra Kelana Jaya',
                 'password' => Hash::make('password123'),
                 'role' => 'satgas',
             ]);

             Satgas::firstOrCreate([
                 'user_id' => $user2->id,
             ], [
                 'nama' => 'Indra Kelana Jaya',
                 'email' => 'indra@gmail.com',
                 'no_wa' => '08432156789',
                 'jabatan' => 'WR I',
                 'penanganan' => 'Diskriminasi',
             ]);

             // ===============================
             // SATGAS 3
             // ===============================
             $user3 = User::firstOrCreate([
                 'email' => 'retno@gmail.com',
             ], [
                 'name' => 'Retno Handayani',
                 'password' => Hash::make('password123'),
                 'role' => 'satgas',
             ]);

             Satgas::firstOrCreate([
                 'user_id' => $user3->id,
             ], [
                 'nama' => 'Retno Handayani',
                 'email' => 'retno@gmail.com',
                 'no_wa' => '082212345678',
                 'jabatan' => 'Dosen BK',
                 'penanganan' => 'Pelecehan Seksual',
             ]);
         }
     }
