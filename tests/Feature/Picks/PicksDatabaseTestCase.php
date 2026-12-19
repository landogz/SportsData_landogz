<?php

namespace Tests\Feature\Picks;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * A real picks database for one test, in memory.
 *
 * The suite has no test database configured — phpunit.xml leaves DB_CONNECTION
 * to the environment, so anything using the default connection would run
 * against whatever MySQL the developer has in .env. Settling holds and
 * replaying settlements both write, so that is not a risk worth taking for
 * the convenience of not writing this class.
 *
 * Instead each test gets its own :memory: sqlite database, and everything is
 * put back afterwards. Nothing outside the test can see it and nothing it
 * does outlives the test.
 *
 * Two tables are needed, and they are deliberately on the same connection:
 *
 *   picks_orders  ours — what was sold and what the gateway did about it
 *   picks         theirs — the graded results the collector reads
 *
 * In production those are different databases on different hosts. The
 * collector reaches the second through config('picks.connection'), which is
 * pointed here, so the code under test takes exactly the path it takes live.
 */
abstract class PicksDatabaseTestCase extends TestCase
{
    protected const CONNECTION = 'picks_testing';

    private ?string $previousDefault = null;

    private mixed $previousPicksConnection = null;

    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.'.self::CONNECTION => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);

        $this->previousDefault = config('database.default');
        $this->previousPicksConnection = config('picks.connection');

        config(['database.default' => self::CONNECTION]);
        config(['picks.connection' => self::CONNECTION]);
        DB::setDefaultConnection(self::CONNECTION);

        // Named individually, not by directory: a bare migrate would pull in
        // the whole backlog, which is exactly what the orders migration's own
        // docblock warns against. Order matters — the second alters the first.
        foreach ([
            '2026_12_01_090000_create_picks_orders_table.php',
            '2026_12_09_090000_add_charge_attempted_at_to_picks_orders.php',
            '2026_12_14_100000_add_capper_and_token_funding_to_picks_orders.php',
            // Needed since OrderCloseoutService reads what a cart still owes
            // back out of the ledger. A close-out is now part of the picks
            // flow, so the picks harness has to carry it.
            '2026_12_14_090000_create_token_ledger_entries_table.php',
        ] as $migration) {
            Artisan::call('migrate', [
                '--database' => self::CONNECTION,
                '--path' => 'database/migrations/'.$migration,
                '--force' => true,
            ]);
        }

        // Wallets, for the close-out path: returning tokens needs a real user
        // row, because TokenLedgerService locks and saves one. Hand-built for
        // the same reason the tokens harness builds it that way - the real
        // users migration drags in the whole backlog.
        Schema::connection(self::CONNECTION)->create('users', function ($table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('privilege')->nullable();
            $table->unsignedInteger('tokens_purchased')->default(0);
            $table->unsignedInteger('tokens_bonus')->default(0);
            $table->unsignedInteger('tokens_makeup')->default(0);
            $table->timestamps();
        });

        // The graded-results table, in the shape the collector reads it:
        // only the columns it selects, so a test cannot accidentally depend
        // on something the real query never asks for.
        Schema::connection(self::CONNECTION)->create('picks', function ($table) {
            $table->integer('pick_id');
            $table->string('group_key')->nullable();
            $table->string('outcome_wl')->nullable();
            $table->string('is_done')->nullable();
        });
    }

    protected function tearDown(): void
    {
        config(['database.default' => $this->previousDefault]);
        config(['picks.connection' => $this->previousPicksConnection]);
        DB::setDefaultConnection((string) $this->previousDefault);

        parent::tearDown();
    }

    /**
     * A graded (or ungraded) result, as the Experts app would have left it.
     *
     * $isDone is the gate. Passing 'N' with an outcome is the exact state
     * that existed in their dev database — a row carrying WIN that nothing
     * had actually graded.
     */
    protected function grade(int $pickId, ?string $outcome, string $isDone = 'Y', ?string $groupKey = null): void
    {
        DB::connection(self::CONNECTION)->table('picks')->insert([
            'pick_id' => $pickId,
            'group_key' => $groupKey,
            'outcome_wl' => $outcome,
            'is_done' => $isDone,
        ]);
    }
}
