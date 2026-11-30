<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class AdminAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = Validator::make(
            ['accounts' => config('kreva.admin_accounts')],
            [
                'accounts' => ['required', 'array', 'size:2'],
                'accounts.*.name' => ['required', 'string', 'max:100', 'distinct'],
                'accounts.*.email' => ['required', 'email', 'max:255', 'distinct'],
                'accounts.*.password' => ['required', 'string', 'min:12'],
            ],
        )->validate()['accounts'];

        DB::transaction(function () use ($accounts): void {
            foreach ($accounts as $account) {
                $user = User::query()->where('email', $account['email'])->first();

                if ($user && $user->role !== Role::Admin->value) {
                    throw new RuntimeException('Email admin sudah digunakan oleh akun non-admin.');
                }

                $nameOwner = User::query()->where('nama_user', $account['name'])->first();
                if ($nameOwner && (! $user || $nameOwner->getAttribute('id_user') !== $user->getAttribute('id_user'))) {
                    throw new RuntimeException('Username admin sudah digunakan oleh akun lain.');
                }

                $user ??= new User();
                $user->forceFill([
                    'nama_user' => $account['name'],
                    'email' => $account['email'],
                    'password' => $account['password'],
                    'role' => Role::Admin->value,
                    'account_type' => 'seller',
                ])->save();
            }
        });

        $this->command?->info('Dua akun admin berhasil disiapkan.');
    }
}
