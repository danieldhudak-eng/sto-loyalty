<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\PointsCredit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        // Customer A — active, has points history
        $userA = User::firstOrCreate(['email' => 'demo.customer@example.test'], [
            'name' => 'Demo Zákazník',
            'password' => Hash::make('password'),
        ]);
        $userA->assignRole('customer');

        $customerA = Customer::updateOrCreate(['sap_id' => '99001'], [
            'user_id'      => $userA->id,
            'company_name' => 'Stavebná firma Ukážka s.r.o.',
            'city'         => 'Bratislava',
            'sales_org'    => '0216',
            'currency'     => 'EUR',
            'email'        => 'demo.customer@example.test',
            'status'       => 'active',
        ]);

        // 3 historical credit imports
        $this->seedCredit($customerA, 1200, now()->subMonths(3), 'import');
        $this->seedCredit($customerA, 1800, now()->subMonths(2), 'import');
        $this->seedCredit($customerA, 1800, now()->subMonths(1), 'import');

        // Customer B — active, fewer points
        $userB = User::firstOrCreate(['email' => 'demo.customer2@example.test'], [
            'name' => 'Demo Zákazník 2',
            'password' => Hash::make('password'),
        ]);
        $userB->assignRole('customer');

        $customerB = Customer::updateOrCreate(['sap_id' => '99002'], [
            'user_id'      => $userB->id,
            'company_name' => 'Maliarstvo Demo s.r.o.',
            'city'         => 'Košice',
            'sales_org'    => '0216',
            'currency'     => 'EUR',
            'email'        => 'demo.customer2@example.test',
            'status'       => 'active',
        ]);
        $this->seedCredit($customerB, 1200, now()->subMonths(1), 'import');

        // Customer C — pending invite, has points but no login
        $customerC = Customer::updateOrCreate(['sap_id' => '99003'], [
            'user_id'      => null,
            'company_name' => 'Nový Zákazník s.r.o.',
            'city'         => 'Žilina',
            'sales_org'    => '0216',
            'currency'     => 'EUR',
            'email'        => 'pending.customer@example.test',
            'status'       => 'pending_invite',
        ]);
        $this->seedCredit($customerC, 600, now()->subMonths(1), 'import');

        // Customer D — active, credit expiring soon (25 days)
        $userD = User::firstOrCreate(['email' => 'expiring.customer@example.test'], [
            'name' => 'Expiry Test',
            'password' => Hash::make('password'),
        ]);
        $userD->assignRole('customer');

        $customerD = Customer::updateOrCreate(['sap_id' => '99004'], [
            'user_id'      => $userD->id,
            'company_name' => 'Expiry Test s.r.o.',
            'city'         => 'Nitra',
            'sales_org'    => '0216',
            'currency'     => 'EUR',
            'email'        => 'expiring.customer@example.test',
            'status'       => 'active',
        ]);

        // Credit expiring in 25 days
        PointsCredit::updateOrCreate(
            ['customer_id' => $customerD->id, 'source' => 'import', 'source_ref' => 'demo_expiring'],
            [
                'amount_initial'   => 500,
                'amount_remaining' => 500,
                'credited_at'      => now()->subYear()->addDays(25 + 1),
                'expires_at'       => now()->addDays(25),
                'source'           => 'import',
                'source_ref'       => 'demo_expiring',
            ]
        );
    }

    private function seedCredit(Customer $customer, int $amount, \Carbon\Carbon $creditedAt, string $source): void
    {
        PointsCredit::updateOrCreate(
            [
                'customer_id' => $customer->id,
                'source'      => $source,
                'source_ref'  => 'demo_' . $customer->sap_id . '_' . $creditedAt->format('Ym'),
            ],
            [
                'amount_initial'   => $amount,
                'amount_remaining' => $amount,
                'credited_at'      => $creditedAt,
                'expires_at'       => $creditedAt->copy()->addYear(),
                'source'           => $source,
                'source_ref'       => 'demo_' . $customer->sap_id . '_' . $creditedAt->format('Ym'),
            ]
        );
    }
}
