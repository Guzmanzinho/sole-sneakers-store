<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ContasDemonstracaoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->criar('admin', 'Administração SOLE', true);
            $this->criar('cliente', 'Cliente SOLE', false);
        });
    }

    private function criar(string $tipo, string $nome, bool $admin): void
    {
        $email = Str::lower(trim((string) config("sole.contas.$tipo.email")));
        $password = (string) config("sole.contas.$tipo.password");

        if ($email === '' && $password === '') {
            $this->command?->warn("Conta $tipo ignorada. Defina as variáveis de demonstração para a criar.");

            return;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            throw new RuntimeException("A conta $tipo exige um email válido e uma palavra-passe com pelo menos 12 caracteres.");
        }

        $utilizador = User::firstOrNew(['email' => $email]);
        if ($utilizador->exists) {
            if ($utilizador->is_admin !== $admin) {
                throw new RuntimeException('A conta existente tem uma função diferente. Use outro email.');
            }

            return;
        }

        $utilizador->forceFill([
            'name' => $nome, 'password' => $password, 'is_admin' => $admin, 'email_verified_at' => now(),
        ])->save();
    }
}
