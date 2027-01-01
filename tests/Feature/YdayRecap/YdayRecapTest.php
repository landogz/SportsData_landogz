<?php

namespace Tests\Feature\YdayRecap;

use App\Http\Controllers\AuthLoginRegisterController;
use App\Models\User;
use App\Repositories\YdayRecap\YdayRecapRepository;
use App\Services\RegisterEmailVerification\RegisterEmailVerificationService;
use App\Services\YdayRecap\YdayRecapService;
use Tests\TestCase;

class YdayRecapTest extends TestCase
{
    private function row(int $id, array $over = []): object
    {
        return (object) ($over + [
            'id' => $id, 'team_id' => $id, 'category' => 'The Good', 'status' => 'Win', 'hidden' => 0,
            'line' => '-3.5', 'the_category' => 'off Win <br> vs &amp; Foe', 'mrt' => '6-0',
            'updated_at' => now()->subHours(5)->toDateTimeString(),
        ]);
    }

    private function fake(array $mins = [], array $core = []): void
    {
        $teams = [];
        foreach (range(1, 9) as $i) {
            $teams[$i] = (object) ['id' => $i, 'team_id' => $i, 'team_name' => "Team{$i}", 'logo' => null];
        }
        $this->mock(YdayRecapRepository::class, function ($m) use ($mins, $core, $teams) {
            $m->shouldReceive('twoMinsRows')->andReturnUsing(fn ($s, $b) => collect($mins["{$s}.{$b}"] ?? []));
            $m->shouldReceive('twoMinsDate')->andReturn('12|29');
            $m->shouldReceive('fourCoreRows')->andReturnUsing(fn ($s) => collect($core[$s] ?? []));
            $m->shouldReceive('fourCoreDate')->andReturn('Week 17');
            $m->shouldReceive('teams')->andReturn($teams);
        });
    }

    private function member(array $attrs = []): User
    {
        return (new User)->forceFill($attrs + ['id' => 5, 'privilege' => 'User', 'permission_level' => 0]);
    }

    public function test_recap_counts_only_visible_graded_games(): void
    {
        $this->fake([
            'nba.ats' => [
                $this->row(1), $this->row(2, ['status' => 'Loss']), $this->row(3, ['status' => 'Ghost']),
                $this->row(4, ['hidden' => 1]), $this->row(5, ['status' => null]), $this->row(6, ['team_id' => 506]),
                $this->row(7, ['status' => 'Push']),
            ],
            'nba.ou' => [$this->row(8, ['category' => 'Misc_ou'])],
        ]);

        $data = $this->getJson('/api/v1/yday-recap?product=2mins&html=1')->assertOk()->json('data');

        $this->assertSame('nba', $data['sport']);
        $this->assertSame('12/29', $data['board']['date']);
        $this->assertSame([2, 1, 1], [$data['board']['wins'], $data['board']['losses'], $data['board']['pushes']]);
        $this->assertSame('off Win vs & Foe', $data['board']['games'][0]['details'][0]['value']);
        $this->assertSame('OU · Misc', $data['board']['games'][3]['tag']);
        $this->assertSame(1, substr_count($data['html'], 'data-ydr-extra'));
        $this->assertStringContainsString('Show all 4', $data['html']);
    }

    public function test_stale_boards_are_left_out(): void
    {
        $old = ['updated_at' => now()->subDays(5)->toDateTimeString()];
        $this->fake(['nba.ats' => [$this->row(1, $old)], 'nfl.ou' => [$this->row(2, $old + ['category' => 'The Overs'])]]);

        $data = $this->getJson('/api/v1/yday-recap?product=2mins&sport=nba')->json('data');

        $this->assertSame('nfl', $data['sport']);
        $this->assertSame('/nfl2minsouy', $data['board']['url']);
    }

    public function test_four_core_maps_foe_and_play_on_per_board(): void
    {
        $row = $this->row(1, ['foe' => '2', 'foe_play' => '3', 'home' => '5-1']);
        $this->fake([], ['nba' => [$row], 'nfl' => [$row]]);
        $service = app(YdayRecapService::class);

        $nba = $service->build('4core', 'nba', null)['board']['games'][0];
        $nfl = $service->build('4core', 'nfl', null)['board']['games'][0];

        $this->assertSame(['Team2', 'Team3'], [$nba['foe'], $nba['play_on']]);
        $this->assertSame(['Team3', 'Team2'], [$nfl['foe'], $nfl['play_on']]);
    }

    public function test_empty_recap_keeps_the_offer(): void
    {
        $this->fake();

        $html = $this->getJson('/api/v1/yday-recap?product=4core&html=1')->assertOk()
            ->assertJsonPath('data.board', null)->json('data.html');

        $this->assertStringContainsString('No 4 Core results yet', $html);
        $this->assertStringContainsString('/login?redirect='.urlencode('/subscriptions?plan=daily'), $html);
        $this->getJson('/api/v1/yday-recap?product=nope')->assertStatus(422)->assertJsonPath('status', false);
    }

    public function test_offer_depends_on_a_real_subscription(): void
    {
        config(['member_access.enforce' => false]);
        $this->fake(['cbb.ats' => [$this->row(1)]]);
        $service = app(YdayRecapService::class);

        $free = $service->build('2mins', null, $this->member())['offer'];
        $this->assertFalse($free['active']);
        $this->assertSame(['$3', '$5'], array_column($free['plans'], 'price'));
        $this->assertSame('/subscriptions?plan=early&sport=cbb', $free['plans'][0]['url']);

        $paid = $service->build('2mins', null, $this->member([
            'subscription_plan' => 'early', 'subscription_expires_at' => now()->addDay(),
            'permission_level' => 1, 'entitled_sports' => ['nba'],
        ]))['offer'];
        $this->assertTrue($paid['active']);
        $this->assertSame('/2mins-matrix?sport=nba', $paid['board_url']);

        $expired = $service->build('2mins', null, $this->member([
            'subscription_plan' => 'weekly', 'subscription_expires_at' => now()->subDay(),
            'permission_level' => 1,
        ]))['offer'];
        $this->assertFalse($expired['active']);
        $this->assertNotSame([], $expired['plans']);
    }

    public function test_members_return_to_subscriptions_after_auth(): void
    {
        $target = '/subscriptions?plan=early&sport=nba';
        $method = new \ReflectionMethod(AuthLoginRegisterController::class, 'memberPostLoginRedirect');
        $method->setAccessible(true);

        $this->assertSame($target, $method->invoke(app(AuthLoginRegisterController::class), $target, '/'));
        $this->assertSame($target, app(RegisterEmailVerificationService::class)->memberPostRegisterRedirect($target));
    }
}
