<?php

namespace Tests\Feature\Tokens;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * A wallet database for one test, in memory.
 *
 * Same reasoning as PicksDatabaseTestCase: the suite configures no test
 * database, so anything on the default connection would write to whatever
 * MySQL happens to be in .env. These tests move balances, so that is not a
 * risk worth taking.
 *
 * users is built here rather than migrated. Its real migration is one of the
 * oldest in the repo and drags in a long tail of later alters; all these
 * tests need is an id and the three balance columns, and building exactly
 * that keeps the setup honest about its dependencies.
 */
abstract class TokensDatabaseTestCase extends TestCase
{
    protected const CONNECTION = 'tokens_testing';

    private ?string $previousDefault = null;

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
        config(['database.default' => self::CONNECTION]);
        DB::setDefaultConnection(self::CONNECTION);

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

        Artisan::call('migrate', [
            '--database' => self::CONNECTION,
            '--path' => 'database/migrations/2026_12_14_090000_create_token_ledger_entries_table.php',
            '--force' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Schema::connection(self::CONNECTION)->dropAllTables();

        if ($this->previousDefault !== null) {
            config(['database.default' => $this->previousDefault]);
            DB::setDefaultConnection($this->previousDefault);
        }

        parent::tearDown();
    }

    protected function member(int $green = 0, int $yellow = 0, int $blue = 0): User
    {
        return User::query()->create([
            'name' => 'Test Member',
            'email' => 'member'.uniqid().'@example.test',
            'tokens_purchased' => $green,
            'tokens_bonus' => $yellow,
            'tokens_makeup' => $blue,
        ]);
    }
}
