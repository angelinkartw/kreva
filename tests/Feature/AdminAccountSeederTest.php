<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_exactly_two_admin_accounts_that_can_sign_in(): void
    {
        config()->set('kreva.admin_accounts', [
            [
                'name' => 'admin-satu',
                'email' => 'admin1@example.test',
                'password' => 'SecurePassword#123',
            ],
            [
                'name' => 'admin-dua',
                'email' => 'admin2@example.test',
                'password' => 'AnotherPassword#456',
            ],
        ]);

        $this->seed(AdminAccountSeeder::class);
        $this->seed(AdminAccountSeeder::class);

        $this->assertDatabaseCount('users', 2);
        $this->assertSame(2, User::where('role', 'admin')->count());

        foreach ([
            ['name' => 'admin-satu', 'password' => 'SecurePassword#123'],
            ['name' => 'admin-dua', 'password' => 'AnotherPassword#456'],
        ] as $account) {
            $user = User::where('nama_user', $account['name'])->firstOrFail();
            $this->assertTrue(Hash::check($account['password'], $user->password));

            $this->post(route('login.store'), [
                'username' => $account['name'],
                'account_type' => 'admin',
                'password' => $account['password'],
            ])->assertRedirect(route('admin.dashboard'));

            $this->post(route('logout'))->assertRedirect('/');
        }
    }
}
