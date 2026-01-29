<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ProfissionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Limpar profissionais existentes para evitar duplicatas
        DB::table('profissionais')->delete();
        DB::table('users')->where('email', 'like', '%@profissional.com')->delete();
        
        // Criar usuário profissional
        $profissionalUser = \App\Models\User::create([
            'name' => 'João Profissional',
            'email' => 'joao@profissional.com',
            'password' => Hash::make('prof123'),
            'tipo' => 'profissional',
            'mostrar_agenda_comprometida' => false,
            'email_verified_at' => now(),
        ]);

        // Criar registro profissional vinculado
        \App\Models\Profissional::create([
            'user_id' => $profissionalUser->id,
            'telefone' => '(11) 99999-8888',
            'percentual_comissao' => 50.00,
            'ativo' => 1,
        ]);

        // Criar segundo profissional
        $profissionalUser2 = \App\Models\User::create([
            'name' => 'Maria Profissional',
            'email' => 'maria@profissional.com',
            'password' => Hash::make('prof123'),
            'tipo' => 'profissional',
            'mostrar_agenda_comprometida' => false,
            'email_verified_at' => now(),
        ]);

        \App\Models\Profissional::create([
            'user_id' => $profissionalUser2->id,
            'telefone' => '(11) 97777-6666',
            'percentual_comissao' => 50.00,
            'ativo' => 1,
        ]);

        $this->command->info('Profissionais criados com sucesso!');
        $this->command->info('Login João: joao@profissional.com / prof123');
        $this->command->info('Login Maria: maria@profissional.com / prof123');
    }
}
