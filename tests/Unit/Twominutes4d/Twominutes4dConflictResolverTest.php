<?php

namespace Tests\Unit\Twominutes4d;

use App\Services\Twominutes4d\Twominutes4dConflictResolver;
use Tests\TestCase;

class Twominutes4dConflictResolverTest extends TestCase
{
    public function test_sport_with_no_rows_resolves_to_no_games(): void
    {
        $resolved = app(Twominutes4dConflictResolver::class)->resolve([]);

        $this->assertSame([], $resolved['games']);
        $this->assertSame([], $resolved['by_team']);
        $this->assertSame([], $resolved['by_uuid']);
    }
}
