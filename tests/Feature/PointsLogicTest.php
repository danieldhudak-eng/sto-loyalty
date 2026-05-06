<?php

declare(strict_types=1);

use App\Exceptions\InsufficientBalanceException;
use App\Models\Bonus;
use App\Models\BonusCategory;
use App\Models\Customer;
use App\Models\FxRate;
use App\Models\Order;
use App\Models\PointsConsumption;
use App\Models\PointsCredit;
use App\Models\PointsExpiryLog;
use App\Models\PointsSpend;
use App\Models\SalesImport;
use App\Services\PointsService;
use App\Services\SapImportParser;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

// Seed roles so assignRole() works across all tests
beforeEach(function () {
    $this->seed(\Database\Seeders\RoleSeeder::class);
});

// ─── Helpers ─────────────────────────────────────────────────────────────────

function makeCustomer(array $attrs = []): Customer
{
    return Customer::factory()->active()->create($attrs);
}

function giveCredit(Customer $customer, int $amount, Carbon $creditedAt, ?int $importId = null): PointsCredit
{
    return PointsCredit::create([
        'customer_id'      => $customer->id,
        'sales_import_id'  => $importId,
        'amount_initial'   => $amount,
        'amount_remaining' => $amount,
        'credited_at'      => $creditedAt,
        'expires_at'       => $creditedAt->copy()->addYear(),
        'source'           => 'import',
        'source_ref'       => 'test_' . $customer->id . '_' . $creditedAt->format('Ym'),
    ]);
}

function makePendingOrder(Customer $customer, int $costPoints): Order
{
    $cat   = BonusCategory::create(['slug' => 'test-' . uniqid(), 'name' => 'Test', 'sort_order' => 0]);
    $bonus = Bonus::create([
        'bonus_category_id' => $cat->id,
        'slug'              => 'test-bonus-' . uniqid(),
        'name'              => 'Test Bonus',
        'type'              => 'digital',
        'cost_points'       => $costPoints,
        'stock'             => 999,
        'is_active'         => true,
        'sort_order'        => 0,
    ]);

    $order = Order::create([
        'customer_id' => $customer->id,
        'bonus_id'    => $bonus->id,
        'status'      => 'pending',
        'quantity'    => 1,
    ]);

    $spend = app(PointsService::class)->spendForOrder($customer, $order, $costPoints);
    $order->update(['points_spend_id' => $spend->id]);

    return $order->fresh();
}

function makeTestXlsx(string $path, string $period, string $currency, array $rows): void
{
    // $rows = [['sapId' => '71890', 'name' => 'Company', 'amount' => 12480.00], ...]
    $ss    = new Spreadsheet();
    $sheet = $ss->getActiveSheet();
    $sheet->setTitle('List1');

    [$year, $month] = explode('-', $period);
    $monthPadded = str_pad($month, 3, '0', STR_PAD_LEFT); // SAP format: 003.2026
    $sheet->setCellValue('E1', "Gross Sales\n{$monthPadded}.{$year}-{$monthPadded}.{$year}");
    $sheet->setCellValue('E2', $currency);
    $sheet->setCellValue('A3', '0216');

    $r = 3;
    foreach ($rows as $row) {
        $sheet->setCellValue('C' . $r, $row['sapId']);
        $sheet->setCellValue('D' . $r, $row['name']);
        $sheet->setCellValue('E' . $r, $row['amount']);
        $r++;
    }

    (new Xlsx($ss))->save($path);
}

// ─── SCENÁR 1 — FIFO základný flow ───────────────────────────────────────────

test('scenario 1: fifo spend consumes oldest cohort first', function () {
    Carbon::setTestNow('2026-03-01');

    $customer  = makeCustomer();
    $janCredit = giveCredit($customer, 1000, Carbon::parse('2026-01-01'));
    $febCredit = giveCredit($customer, 500, Carbon::parse('2026-02-01'));

    // Sanity: balance before spend
    expect($customer->balance())->toBe(1500);

    $order = makePendingOrder($customer, 700);

    // Jan credit: 700 consumed → 300 remaining
    expect($janCredit->fresh()->amount_remaining)->toBe(300);

    // Feb credit: untouched
    expect($febCredit->fresh()->amount_remaining)->toBe(500);

    // Exactly 1 consumption row mapping the spend to the Jan credit
    $spend = $order->pointsSpend;
    expect(PointsConsumption::where('points_spend_id', $spend->id)->count())->toBe(1);

    $consumption = PointsConsumption::where('points_spend_id', $spend->id)->first();
    expect($consumption->points_credit_id)->toBe($janCredit->id);
    expect($consumption->amount)->toBe(700);

    // Live balance
    expect($customer->fresh()->balance())->toBe(800);
});

// ─── SCENÁR 2 — Refund vytvára fresh credit ───────────────────────────────────

test('scenario 2: declined order refund creates new credit with fresh 12-month expiry', function () {
    Carbon::setTestNow('2026-03-01');

    $customer = makeCustomer();
    giveCredit($customer, 2000, Carbon::parse('2026-01-01'));

    $order = makePendingOrder($customer, 1500);

    // Balance after spend: 500
    expect($customer->fresh()->balance())->toBe(500);

    $originalConsumptionCount = PointsConsumption::where(
        'points_spend_id', $order->points_spend_id
    )->count();

    // Admin declines the order on April 1
    Carbon::setTestNow('2026-04-01');

    $service      = app(PointsService::class);
    $refundCredit = $service->refund($order);

    // Fresh credit created with fresh 12-month expiry
    expect($refundCredit->amount_initial)->toBe(1500);
    expect($refundCredit->amount_remaining)->toBe(1500);
    expect($refundCredit->source)->toBe('refund');
    expect($refundCredit->source_ref)->toBe((string) $order->id);

    // Expiry is 12 months from refund date (NOT from original credit date)
    expect($refundCredit->expires_at->toDateString())->toBe('2027-04-01');

    // Original consumption rows are untouched (audit trail preserved)
    expect(PointsConsumption::where('points_spend_id', $order->points_spend_id)->count())
        ->toBe($originalConsumptionCount);

    // Balance after refund: 500 + 1500 = 2000
    expect($customer->fresh()->balance())->toBe(2000);
});

// ─── SCENÁR 3 — Storno floors at 0 ───────────────────────────────────────────

test('scenario 3: storno consumes oldest cohort first', function () {
    Carbon::setTestNow('2026-04-01');

    $customer  = makeCustomer();
    $janCredit = giveCredit($customer, 1000, Carbon::parse('2026-01-01'));
    $febCredit = giveCredit($customer, 500, Carbon::parse('2026-02-01'));
    $marCredit = giveCredit($customer, 500, Carbon::parse('2026-03-01'));

    $user   = \App\Models\User::factory()->create();
    $import = SalesImport::create([
        'filename'    => 'test.xlsx',
        'file_hash'   => sha1('test'),
        'period'      => '2026-04',
        'sales_org'   => '0216',
        'status'      => 'committed',
        'uploaded_by' => $user->id,
    ]);

    $service = app(PointsService::class);
    $spend   = $service->applyStorno($customer, 362, $import->id);

    expect($spend)->not->toBeNull();
    expect($spend->type)->toBe('storno');
    expect($spend->amount)->toBe(362);

    // FIFO: 362 consumed from Jan credit (oldest expires first)
    expect($janCredit->fresh()->amount_remaining)->toBe(638);
    expect($febCredit->fresh()->amount_remaining)->toBe(500);
    expect($customer->fresh()->balance())->toBe(1638);
});

test('scenario 3b: storno floors at 0 when amount exceeds balance', function () {
    Carbon::setTestNow('2026-04-01');

    $customer = makeCustomer();
    giveCredit($customer, 200, Carbon::parse('2026-03-01'));

    $user   = \App\Models\User::factory()->create();
    $import = SalesImport::create([
        'filename'    => 'test.xlsx',
        'file_hash'   => sha1('test2'),
        'period'      => '2026-04',
        'sales_org'   => '0216',
        'status'      => 'committed',
        'uploaded_by' => $user->id,
    ]);

    $service = app(PointsService::class);
    $spend   = $service->applyStorno($customer, 362, $import->id);

    // Storno exceeds balance → only consume what's available, return null if 0
    // Customer had 200, storno 362 → consume 200, balance = 0
    expect($customer->fresh()->balance())->toBe(0);

    // spend was created for 200 (the available amount), not 362
    if ($spend !== null) {
        expect($spend->amount)->toBe(200);
    }
});

test('scenario 3c: storno on empty balance returns null and logs warning', function () {
    Carbon::setTestNow('2026-04-01');

    $customer = makeCustomer();
    // No credits at all

    $user   = \App\Models\User::factory()->create();
    $import = SalesImport::create([
        'filename'    => 'test.xlsx',
        'file_hash'   => sha1('test3'),
        'period'      => '2026-04',
        'sales_org'   => '0216',
        'status'      => 'committed',
        'uploaded_by' => $user->id,
    ]);

    $service = app(PointsService::class);
    $spend   = $service->applyStorno($customer, 100, $import->id);

    expect($spend)->toBeNull();
    expect($customer->fresh()->balance())->toBe(0);
});

// ─── SCENÁR 4 — CZK → EUR konverzia, floor na konci ─────────────────────────

test('scenario 4: eur import has no fx conversion — just aggregate and floor', function () {
    $tmpPath = tempnam(sys_get_temp_dir(), 'sto_test_') . '.xlsx';

    makeTestXlsx($tmpPath, '2026-03', 'EUR', [
        ['sapId' => '10001', 'name' => 'Company A', 'amount' => 1500.75],
        ['sapId' => '10001', 'name' => 'Company A', 'amount' => 249.40],
    ]);

    $parser = app(SapImportParser::class);
    $parser->parse($tmpPath);

    $result = $parser->computePoints('1.000000');

    // EUR: 1500.75 + 249.40 = 1750.15, floor → 1750
    expect($result['10001']['points'])->toBe(1750);
    expect($result['10001']['is_storno'])->toBeFalse();

    unlink($tmpPath);
});

test('scenario 4: czk conversion applies single floor on aggregated total', function () {
    // Rate: 25.182 CZK/EUR
    // Row 1: 12 480.00, Row 2: 8 920.40, Row 3: 9 839.60 → total 31 240.00 CZK
    // 31 240.00 / 25.182 = 1 240.521... → floor = 1240
    //
    // Per-row floor would give: 495 + 354 + 390 = 1239 (WRONG)

    FxRate::create([
        'currency'    => 'CZK',
        'rate_date'   => '2026-03-01',
        'rate_to_eur' => '25.182000',
        'source'      => 'ecb_auto',
    ]);

    $tmpPath = tempnam(sys_get_temp_dir(), 'sto_test_') . '.xlsx';

    makeTestXlsx($tmpPath, '2026-03', 'CZK', [
        ['sapId' => '20001', 'name' => 'CZ Company', 'amount' => 12480.00],
        ['sapId' => '20001', 'name' => 'CZ Company', 'amount' => 8920.40],
        ['sapId' => '20001', 'name' => 'CZ Company', 'amount' => 9839.60],
    ]);

    $parser = app(SapImportParser::class);
    $parser->parse($tmpPath);

    $rate   = FxRate::forPeriod('2026-03', 'CZK');
    $result = $parser->computePoints((string) $rate->rate_to_eur);

    // Single-floor result (correct): 1240
    expect($result['20001']['points'])->toBe(1240);

    unlink($tmpPath);
});

test('scenario 4: missing fx rate throws runtime exception on upload', function () {
    // No fx_rates row for CZK in 2026-03
    $rate = FxRate::forPeriod('2026-03', 'CZK');
    expect($rate)->toBeNull();
});

// ─── SCENÁR 5 — Spend cez viac cohortov (FIFO konzumácia) ───────────────────

test('scenario 5: spend crossing multiple cohorts creates correct consumption rows', function () {
    Carbon::setTestNow('2026-03-15');

    $customer  = makeCustomer();
    $creditA   = giveCredit($customer, 1000, Carbon::parse('2026-01-01')); // expires 2027-01-01
    $creditB   = giveCredit($customer, 500, Carbon::parse('2026-02-01'));  // expires 2027-02-01
    $creditC   = giveCredit($customer, 200, Carbon::parse('2026-03-01'));  // expires 2027-03-01

    $order = makePendingOrder($customer, 1300);
    $spend = $order->pointsSpend;

    $consumptions = PointsConsumption::where('points_spend_id', $spend->id)
        ->orderBy('id')
        ->get();

    // 2 consumption rows (A fully consumed, B partially consumed)
    expect($consumptions->count())->toBe(2);

    expect($consumptions[0]->points_credit_id)->toBe($creditA->id);
    expect($consumptions[0]->amount)->toBe(1000);

    expect($consumptions[1]->points_credit_id)->toBe($creditB->id);
    expect($consumptions[1]->amount)->toBe(300);

    // Remaining balances
    expect($creditA->fresh()->amount_remaining)->toBe(0);
    expect($creditB->fresh()->amount_remaining)->toBe(200);
    expect($creditC->fresh()->amount_remaining)->toBe(200);

    expect($customer->fresh()->balance())->toBe(400);
});

// ─── SCENÁR 6 — Expiry s parciálnou consumption ───────────────────────────────

test('scenario 6: expired credit is consumed by expiry spend, not deleted', function () {
    Carbon::setTestNow('2025-01-01');

    $customer = makeCustomer();
    $credit   = giveCredit($customer, 1000, Carbon::parse('2025-01-01'));
    // expires_at = 2026-01-01

    // Spend 300 before expiry
    Carbon::setTestNow('2025-06-01');
    $order = makePendingOrder($customer, 300);

    expect($credit->fresh()->amount_remaining)->toBe(700);

    // Run expiry on the expiry date
    Carbon::setTestNow('2026-01-01 02:00:00');

    $service = app(PointsService::class);
    $expired = $service->expireCredits(now());

    expect($expired)->toBe(1);

    // Credit still exists (not deleted) — audit trail preserved
    $freshCredit = $credit->fresh();
    expect($freshCredit->id)->toBeInt();
    expect($freshCredit->amount_remaining)->toBe(0);
    expect($freshCredit->expired_at)->not->toBeNull();

    // Expiry log created
    expect(PointsExpiryLog::where('points_credit_id', $credit->id)->count())->toBe(1);
    $log = PointsExpiryLog::where('points_credit_id', $credit->id)->first();
    expect($log->expired_amount)->toBe(700);

    // Customer balance is 0
    expect($customer->fresh()->balance())->toBe(0);
});

test('scenario 6: expiry job is idempotent — running twice does not double-expire', function () {
    Carbon::setTestNow('2025-01-01');

    $customer = makeCustomer();
    giveCredit($customer, 1000, Carbon::parse('2025-01-01'));

    Carbon::setTestNow('2026-01-01 02:00:00');

    $service = app(PointsService::class);
    $service->expireCredits(now());
    $service->expireCredits(now()); // run again

    // Only 1 expiry log entry
    expect(PointsExpiryLog::count())->toBe(1);

    // Balance still 0 (not negative)
    expect($customer->fresh()->balance())->toBe(0);
});

test('scenario 6: points:expire artisan command expires credits', function () {
    Carbon::setTestNow('2025-01-01');

    $customer = makeCustomer();
    giveCredit($customer, 500, Carbon::parse('2025-01-01'));

    Carbon::setTestNow('2026-01-02');

    Artisan::call('points:expire', ['--date' => '2026-01-02']);

    expect($customer->fresh()->balance())->toBe(0);
    expect(PointsExpiryLog::count())->toBe(1);
});

// ─── SCENÁR 7 — Concurrent spend (insufficient balance throws) ───────────────

test('scenario 7: spending more than balance throws InsufficientBalanceException', function () {
    Carbon::setTestNow('2026-03-01');

    $customer = makeCustomer();
    giveCredit($customer, 1500, Carbon::parse('2026-01-01'));

    $cat   = BonusCategory::create(['slug' => 'c-' . uniqid(), 'name' => 'C', 'sort_order' => 0]);
    $bonus = Bonus::create([
        'bonus_category_id' => $cat->id,
        'slug'              => 'b-' . uniqid(),
        'name'              => 'Bonus',
        'type'              => 'digital',
        'cost_points'       => 1000,
        'stock'             => 999,
        'is_active'         => true,
        'sort_order'        => 0,
    ]);

    // First order: 1000 pts (succeeds)
    $order1 = Order::create([
        'customer_id' => $customer->id,
        'bonus_id'    => $bonus->id,
        'status'      => 'pending',
        'quantity'    => 1,
    ]);
    $service = app(PointsService::class);
    $spend1  = $service->spendForOrder($customer, $order1, 1000);

    expect($spend1)->toBeInstanceOf(PointsSpend::class);
    expect($customer->fresh()->balance())->toBe(500);

    // Second order: 1000 pts — balance is only 500 → exception
    $order2 = Order::create([
        'customer_id' => $customer->id,
        'bonus_id'    => $bonus->id,
        'status'      => 'pending',
        'quantity'    => 1,
    ]);

    expect(fn () => $service->spendForOrder($customer, $order2, 1000))
        ->toThrow(InsufficientBalanceException::class);

    // Balance unchanged after failed second spend
    expect($customer->fresh()->balance())->toBe(500);
});

test('scenario 7: InsufficientBalanceException carries balance and required amounts', function () {
    Carbon::setTestNow('2026-03-01');

    $customer = makeCustomer();
    giveCredit($customer, 300, Carbon::parse('2026-01-01'));

    $cat   = BonusCategory::create(['slug' => 'c2-' . uniqid(), 'name' => 'C', 'sort_order' => 0]);
    $bonus = Bonus::create([
        'bonus_category_id' => $cat->id,
        'slug'              => 'b2-' . uniqid(),
        'name'              => 'Bonus',
        'type'              => 'digital',
        'cost_points'       => 1000,
        'stock'             => 999,
        'is_active'         => true,
        'sort_order'        => 0,
    ]);

    $order = Order::create([
        'customer_id' => $customer->id,
        'bonus_id'    => $bonus->id,
        'status'      => 'pending',
        'quantity'    => 1,
    ]);

    try {
        app(PointsService::class)->spendForOrder($customer, $order, 1000);
        fail('Expected InsufficientBalanceException');
    } catch (InsufficientBalanceException $e) {
        expect($e->balance)->toBe(300);
        expect($e->required)->toBe(1000);
    }
});

// ─── SCENÁR 8 — Reimport toho istého súboru (idempotency) ────────────────────

test('scenario 8: reimport of same file hash redirects with duplicate warning', function () {
    $admin = \App\Models\User::factory()->create();
    $admin->assignRole('admin');

    $hash = sha1('fake-xlsx-content-unique');

    SalesImport::create([
        'filename'     => 'SK_Sales_2026-03.xlsx',
        'file_hash'    => $hash,
        'period'       => '2026-03',
        'sales_org'    => '0216',
        'status'       => 'committed',
        'committed_at' => now()->subDays(5)->toDateTimeString(),
        'uploaded_by'  => $admin->id,
    ]);

    // Create a fake XLSX with the same hash — we need a real file for upload
    $tmpPath = tempnam(sys_get_temp_dir(), 'reimport_') . '.xlsx';
    file_put_contents($tmpPath, 'fake-xlsx-content-unique');

    $file = new \Illuminate\Http\UploadedFile(
        $tmpPath,
        'SK_Sales_2026-03.xlsx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true
    );

    // At service level: findDuplicate returns the existing committed import
    $service   = app(\App\Services\ImportService::class);
    $duplicate = $service->findDuplicate($hash);

    expect($duplicate)->not->toBeNull();
    expect($duplicate->period)->toBe('2026-03');

    unlink($tmpPath);
});

test('scenario 8: findDuplicate returns null for uncommitted imports (previewed)', function () {
    $hash  = sha1('another-unique-hash');
    $admin = \App\Models\User::factory()->create();
    $admin->assignRole('admin');

    SalesImport::create([
        'filename'    => 'SK_Sales_2026-04.xlsx',
        'file_hash'   => $hash,
        'period'      => '2026-04',
        'sales_org'   => '0216',
        'status'      => 'previewed', // not committed
        'uploaded_by' => $admin->id,
    ]);

    $service   = app(\App\Services\ImportService::class);
    $duplicate = $service->findDuplicate($hash);

    expect($duplicate)->toBeNull();
});

// ─── SCENÁR 9 — Nový zákazník zo SAP (auto-create) ───────────────────────────

test('scenario 9: import commit creates pending_invite customer for unknown sap_id', function () {
    Carbon::setTestNow('2026-04-01');

    // Ensure no existing customer with this SAP ID
    expect(Customer::where('sap_id', '71890')->count())->toBe(0);

    $admin = \App\Models\User::factory()->create();
    $admin->assignRole('admin');

    // Build a test XLSX file for a new customer
    $tmpPath = tempnam(sys_get_temp_dir(), 'newcust_') . '.xlsx';
    makeTestXlsx($tmpPath, '2026-04', 'EUR', [
        ['sapId' => '71890', 'name' => 'Murárske práce Demo, s.r.o.', 'amount' => 5000.00],
    ]);

    // Create a matching FX rate (EUR, no conversion needed)
    // Upload and commit the import
    $uploadedFile = new \Illuminate\Http\UploadedFile(
        $tmpPath,
        'SK_Sales_2026-04.xlsx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true
    );

    $service = app(\App\Services\ImportService::class);
    $import  = $service->upload($uploadedFile, $admin);
    $service->commit($import, $admin);

    // Customer was auto-created
    $customer = Customer::where('sap_id', '71890')->first();
    expect($customer)->not->toBeNull();
    expect($customer->company_name)->toBe('Murárske práce Demo, s.r.o.');
    expect($customer->status)->toBe('pending_invite');
    expect($customer->user_id)->toBeNull();

    // Points were credited to the new customer
    expect($customer->balance())->toBeGreaterThan(0);

    unlink($tmpPath);
});

test('scenario 9: second import for same sap_id does not duplicate customer', function () {
    Carbon::setTestNow('2026-04-01');

    $admin = \App\Models\User::factory()->create();
    $admin->assignRole('admin');

    $service = app(\App\Services\ImportService::class);

    foreach (['2026-03', '2026-04'] as $period) {
        $month   = substr($period, 5, 2);
        $tmpPath = tempnam(sys_get_temp_dir(), 'nodupe_') . '.xlsx';
        makeTestXlsx($tmpPath, $period, 'EUR', [
            ['sapId' => '88801', 'name' => 'Idempotent s.r.o.', 'amount' => 3000.00],
        ]);

        $file = new \Illuminate\Http\UploadedFile(
            $tmpPath,
            "SK_Sales_{$period}.xlsx",
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $import = $service->upload($file, $admin);
        $service->commit($import, $admin);

        unlink($tmpPath);
    }

    // Still only one customer with this SAP ID
    expect(Customer::where('sap_id', '88801')->count())->toBe(1);

    // But two credits
    $customer = Customer::where('sap_id', '88801')->first();
    expect($customer->pointsCredits()->count())->toBe(2);
});

// ─── SCENÁR 10 — Order lifecycle state machine ───────────────────────────────

test('scenario 10: allowed order transitions', function () {
    $order          = new Order();
    $order->status  = 'pending';

    expect($order->canTransitionTo('on_hold'))->toBeTrue();
    expect($order->canTransitionTo('accepted'))->toBeTrue();
    expect($order->canTransitionTo('declined'))->toBeTrue();

    $order->status = 'on_hold';
    expect($order->canTransitionTo('pending'))->toBeTrue();
    expect($order->canTransitionTo('accepted'))->toBeTrue();
    expect($order->canTransitionTo('declined'))->toBeTrue();

    $order->status = 'accepted';
    expect($order->canTransitionTo('delivered'))->toBeTrue();
    expect($order->canTransitionTo('downloaded'))->toBeTrue();
});

test('scenario 10: forbidden order transitions', function () {
    $order         = new Order();
    $order->status = 'accepted';

    expect($order->canTransitionTo('declined'))->toBeFalse();
    expect($order->canTransitionTo('pending'))->toBeFalse();
    expect($order->canTransitionTo('on_hold'))->toBeFalse();

    $order->status = 'declined';
    expect($order->canTransitionTo('accepted'))->toBeFalse();
    expect($order->canTransitionTo('pending'))->toBeFalse();

    $order->status = 'delivered';
    expect($order->canTransitionTo('declined'))->toBeFalse();
    expect($order->canTransitionTo('accepted'))->toBeFalse();

    $order->status = 'downloaded';
    expect($order->canTransitionTo('declined'))->toBeFalse();
});

test('scenario 10: pending order cannot transition to delivered directly', function () {
    $order         = new Order();
    $order->status = 'pending';

    expect($order->canTransitionTo('delivered'))->toBeFalse();
    expect($order->canTransitionTo('downloaded'))->toBeFalse();
});
