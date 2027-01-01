<?php

namespace Tests\Unit\ScheduleBuilder;

use App\Models\User;
use App\Repositories\ScheduleBuilder\SportScheduleBuilderRepository;
use App\Services\ScheduleBuilder\SportScheduleBuilderService;
use App\Services\ScheduleBuilder\SportScheduleFileParser;
use App\Services\ScheduleBuilder\SportTeamMapper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SportScheduleBuilderTest extends TestCase
{
    public function test_nba_mapper_uses_sample_city_names(): void
    {
        $repo = app(SportScheduleBuilderRepository::class);
        $teams = $repo->loadTeams('nba');
        $mapper = app(SportTeamMapper::class);

        $this->assertSame(
            ['name' => 'New Jersey', 'edit' => true],
            $mapper->mapEspn('nba', [
                'abbreviation' => 'BKN',
                'location' => 'Brooklyn',
                'name' => 'Nets',
                'displayName' => 'Brooklyn Nets',
            ], $teams)
        );
        $this->assertSame(
            ['name' => 'Seattle', 'edit' => true],
            $mapper->mapEspn('nba', [
                'abbreviation' => 'OKC',
                'location' => 'Oklahoma City',
                'name' => 'Thunder',
                'displayName' => 'Oklahoma City Thunder',
            ], $teams)
        );
        $this->assertSame(
            ['name' => 'LA Clippers', 'edit' => true],
            $mapper->mapEspn('nba', [
                'abbreviation' => 'LAC',
                'location' => 'LA',
                'name' => 'Clippers',
                'displayName' => 'LA Clippers',
            ], $teams)
        );
        $this->assertSame(
            ['name' => 'LA Lakers', 'edit' => true],
            $mapper->mapEspn('nba', [
                'abbreviation' => 'LAL',
                'location' => 'Los Angeles',
                'name' => 'Lakers',
                'displayName' => 'Los Angeles Lakers',
            ], $teams)
        );
    }

    public function test_cfb_and_nfl_mappers_use_marc_spellings(): void
    {
        $repo = app(SportScheduleBuilderRepository::class);
        $mapper = app(SportTeamMapper::class);
        $cfb = $repo->loadTeams('cfb');
        $nfl = $repo->loadTeams('nfl');

        $this->assertSame('MISSISSIPPI', $mapper->mapEspn('cfb', [
            'abbreviation' => 'MISS',
            'location' => 'Ole Miss',
            'name' => 'Rebels',
            'displayName' => 'Ole Miss Rebels',
        ], $cfb)['name']);
        $this->assertSame('MIAMI FLA', $mapper->mapEspn('cfb', [
            'abbreviation' => 'MIA',
            'location' => 'Miami',
            'name' => 'Hurricanes',
            'displayName' => 'Miami Hurricanes',
        ], $cfb)['name']);
        $this->assertSame('BOSTON COLL', $mapper->mapEspn('cfb', [
            'abbreviation' => 'BC',
            'location' => 'Boston College',
            'name' => 'Eagles',
            'displayName' => 'Boston College Eagles',
        ], $cfb)['name']);
        $this->assertSame('OAKL', $mapper->mapEspn('nfl', [
            'abbreviation' => 'LV',
            'location' => 'Las Vegas',
            'name' => 'Raiders',
            'displayName' => 'Las Vegas Raiders',
        ], $nfl)['name']);
        $this->assertSame('SDGO', $mapper->mapEspn('nfl', [
            'abbreviation' => 'LAC',
            'location' => 'Los Angeles',
            'name' => 'Chargers',
            'displayName' => 'Los Angeles Chargers',
        ], $nfl)['name']);
        $this->assertSame('SLOU', $mapper->mapEspn('nfl', [
            'abbreviation' => 'LAR',
            'location' => 'Los Angeles',
            'name' => 'Rams',
            'displayName' => 'Los Angeles Rams',
        ], $nfl)['name']);
    }

    public function test_nba_preview_and_export_keep_line_and_ou(): void
    {
        Http::fake([
            'site.api.espn.com/apis/site/v2/sports/basketball/nba/scoreboard*' => Http::response([
                'events' => [$this->event('401910001', [
                    ['homeAway' => 'home', 'score' => '110', 'team' => [
                        'abbreviation' => 'BKN', 'location' => 'Brooklyn', 'name' => 'Nets', 'displayName' => 'Brooklyn Nets',
                    ]],
                    ['homeAway' => 'away', 'score' => '104', 'team' => [
                        'abbreviation' => 'NY', 'location' => 'New York', 'name' => 'Knicks', 'displayName' => 'New York Knicks',
                    ]],
                ])],
            ], 200),
            'site.api.espn.com/apis/site/v2/sports/basketball/nba/summary*' => Http::response([
                'pickcenter' => [['spread' => -4.5, 'overUnder' => 220.5]],
            ], 200),
        ]);

        $svc = app(SportScheduleBuilderService::class);
        $preview = $svc->preview('nba', '2026-12-31', withOdds: true);
        $this->assertNotEmpty($preview['rows']);
        $home = null;
        foreach ($preview['rows'] as $row) {
            if (($row['Team'] ?? '') === 'New Jersey') {
                $home = $row;
                break;
            }
        }
        $this->assertNotNull($home);
        $this->assertSame('New York', $home['Foe']);
        $this->assertSame('-4.5', $home['Line']);
        $this->assertSame('220.5', $home['OULine']);

        $export = $svc->export('nba', '2026-12-31', withOdds: true);
        $this->assertSame('NBA_20261231_logs.csv', $export['filename']);
        $this->assertStringContainsString('Team,Foe,Date,Site,Line,OULine,TScore,FScore,SU,ATS,OUATS,RVNG', $export['body']);
        $this->assertStringContainsString('New Jersey,New York,', $export['body']);
        $this->assertStringContainsString('220.5', $export['body']);
    }

    public function test_cfb_export_matches_sample_columns(): void
    {
        Http::fake([
            'site.api.espn.com/apis/site/v2/sports/football/college-football/scoreboard*' => Http::response([
                'events' => [$this->event('401864494', [
                    ['homeAway' => 'home', 'score' => '24', 'team' => [
                        'abbreviation' => 'MISS', 'location' => 'Ole Miss', 'name' => 'Rebels', 'displayName' => 'Ole Miss Rebels',
                    ]],
                    ['homeAway' => 'away', 'score' => '17', 'team' => [
                        'abbreviation' => 'MIZ', 'location' => 'Missouri', 'name' => 'Tigers', 'displayName' => 'Missouri Tigers',
                    ]],
                ])],
            ], 200),
            'site.api.espn.com/apis/site/v2/sports/football/college-football/summary*' => Http::response([
                'pickcenter' => [['spread' => -3.5, 'overUnder' => 55.5]],
            ], 200),
        ]);

        $export = app(SportScheduleBuilderService::class)->export('cfb', '2026-12-31', withOdds: true);
        $this->assertStringStartsWith("Team\tFoe\tSite\tSite\tSU\tTScore\tFScore\tLine\tOULine\tSite\n", $export['body']);
        $this->assertStringContainsString("MISSISSIPPI\tMISSOURI\t", $export['body']);
        $this->assertStringContainsString("55.5", $export['body']);
    }

    public function test_nfl_export_adds_line_and_ou(): void
    {
        Http::fake([
            'site.api.espn.com/apis/site/v2/sports/football/nfl/scoreboard*' => Http::response([
                'events' => [$this->event('401872657', [
                    ['homeAway' => 'home', 'score' => '7', 'team' => [
                        'abbreviation' => 'LAR', 'location' => 'Los Angeles', 'name' => 'Rams', 'displayName' => 'Los Angeles Rams',
                    ]],
                    ['homeAway' => 'away', 'score' => '27', 'team' => [
                        'abbreviation' => 'SF', 'location' => 'San Francisco', 'name' => '49ers', 'displayName' => 'San Francisco 49ers',
                    ]],
                ], true)],
            ], 200),
            'site.api.espn.com/apis/site/v2/sports/football/nfl/summary*' => Http::response([
                'pickcenter' => [['spread' => 3.5, 'overUnder' => 45.5]],
            ], 200),
        ]);

        $export = app(SportScheduleBuilderService::class)->export('nfl', '2026-09-10', withOdds: true);
        $this->assertStringStartsWith("Team\tFoe\tSite\tRVNG\tDate\tSU\tTScore\tFScore\tLine\tOULine\n", $export['body']);
        $this->assertStringContainsString("SLOU\tSFRN\t", $export['body']);
        $this->assertStringContainsString('45.5', $export['body']);
    }

    public function test_preview_api_accepts_nba_sport(): void
    {
        Http::fake([
            'site.api.espn.com/apis/site/v2/sports/basketball/nba/scoreboard*' => Http::response([
                'events' => [$this->event('401910001', [
                    ['homeAway' => 'home', 'score' => '110', 'team' => [
                        'abbreviation' => 'BKN', 'location' => 'Brooklyn', 'name' => 'Nets', 'displayName' => 'Brooklyn Nets',
                    ]],
                    ['homeAway' => 'away', 'score' => '104', 'team' => [
                        'abbreviation' => 'NY', 'location' => 'New York', 'name' => 'Knicks', 'displayName' => 'New York Knicks',
                    ]],
                ])],
            ], 200),
            'site.api.espn.com/apis/site/v2/sports/basketball/nba/summary*' => Http::response([
                'pickcenter' => [['spread' => -4.5, 'overUnder' => 220.5]],
            ], 200),
        ]);

        $admin = new User;
        $admin->id = 1;
        $admin->privilege = 'Admin';

        $this->actingAs($admin)
            ->post('/api/v1/cbb-schedule-builder/preview', [
                'sport' => 'nba',
                'source' => 'espn',
                'date' => '2026-12-31',
                'with_odds' => '1',
            ])
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.sport', 'nba');
    }

    public function test_upload_parses_nba_cfb_nfl_samples_and_keeps_ou(): void
    {
        $parser = app(SportScheduleFileParser::class);
        $repo = app(SportScheduleBuilderRepository::class);

        $nba = $parser->parse('nba', "\xEF\xBB\xBFTeam,Foe,Date,TScore,FScore,SU,ATS,OULINE,OUATS,RVNG\r\nAtlanta,New Jersey,10/23/24,120,116,W,L,224,O,Y3\r\n", $repo->loadTeams('nba'));
        $this->assertCount(1, $nba);
        $this->assertSame('Atlanta', $nba[0]['team']);
        $this->assertSame('New Jersey', $nba[0]['foe']);
        $this->assertSame('10/23/24', $nba[0]['date']);
        $this->assertSame(224.0, $nba[0]['ou_line']);
        $this->assertSame('Y3', $nba[0]['rvng']);

        $cfb = $parser->parse('cfb', "Team\tFoe\tSite\tSite\tSU\tTScore\tFScore\tLine\tOULine\tSite\nMISSISSIPPI\tMISSOURI\tH1\tH1\tW\t24\t17\t-3.5\t55.5\tH1\n", $repo->loadTeams('cfb'));
        $this->assertCount(1, $cfb);
        $this->assertSame('MISSISSIPPI', $cfb[0]['team']);
        $this->assertSame('', $cfb[0]['date']);
        $this->assertSame('MISSISSIPPI', $cfb[0]['key']);
        $this->assertSame(55.5, $cfb[0]['ou_line']);
        $this->assertSame(-3.5, $cfb[0]['line']);

        $nfl = $parser->parse('nfl', "Team\tFoe\tSite\tRVNG\tDate\tSU\tTScore\tFScore\nSEAT\tNENG\tH1\tN3\t09/09/26\tZ\t27\t19\n", $repo->loadTeams('nfl'));
        $this->assertCount(1, $nfl);
        $this->assertSame('SEAT', $nfl[0]['team']);
        $this->assertSame('09/09/26', $nfl[0]['date']);
        $this->assertSame(27, $nfl[0]['t_score']);
        $this->assertSame('N3', $nfl[0]['rvng']);
    }

    public function test_upload_export_keeps_nba_ou_and_builder_columns(): void
    {
        $nbaFile = $this->uploadFile('nba_logs.csv', "Team,Foe,Date,TScore,FScore,SU,ATS,OULINE,OUATS,RVNG\nAtlanta,New Jersey,10/23/24,120,116,W,L,224.5,O,Y3\n");
        $svc = app(SportScheduleBuilderService::class);
        $preview = $svc->preview('nba', source: 'upload', files: [$nbaFile], fillEspn: false);
        $this->assertSame('upload', $preview['mode']);
        $this->assertSame('224.5', $preview['rows'][0]['OULine']);

        $export = $svc->export('nba', source: 'upload', files: [$nbaFile], fillEspn: false);
        $this->assertSame('nba_logs_schedule.csv', $export['filename']);
        $this->assertStringContainsString('Team,Foe,Date,Site,Line,OULine,TScore,FScore,SU,ATS,OUATS,RVNG', $export['body']);
        $this->assertStringContainsString('224.5', $export['body']);

        $cfbFile = $this->uploadFile('CFB_2026Schedule.txt', "Team\tFoe\tSite\tSite\tSU\tTScore\tFScore\tLine\tOULine\tSite\nMISSISSIPPI\tMISSOURI\tH1\tH1\tW\t24\t17\t-3.5\t55.5\tH1\n");
        $cfbExport = $svc->export('cfb', source: 'upload', files: [$cfbFile], fillEspn: false);
        $this->assertStringStartsWith("Team\tFoe\tSite\tSite\tSU\tTScore\tFScore\tLine\tOULine\tSite\n", $cfbExport['body']);
        $this->assertStringContainsString("MISSISSIPPI\tMISSOURI\tH1\tH1\tW\t24\t17\t-3.5\t55.5\tH1", $cfbExport['body']);

        $nflFile = $this->uploadFile('NFL_2026Schedule.txt', "Team\tFoe\tSite\tRVNG\tDate\tSU\tTScore\tFScore\tLine\tOULine\nSLOU\tSFRN\tN\tN1\t09/10/26\tL\t7\t27\t3.5\t45.5\n");
        $nflExport = $svc->export('nfl', source: 'upload', files: [$nflFile], fillEspn: false);
        $this->assertStringStartsWith("Team\tFoe\tSite\tRVNG\tDate\tSU\tTScore\tFScore\tLine\tOULine\n", $nflExport['body']);
        $this->assertStringContainsString("SLOU\tSFRN\tN\tN1\t09/10/26\tL\t7\t27\t3.5\t45.5", $nflExport['body']);
    }

    public function test_upload_fill_espn_adds_line_when_date_present(): void
    {
        Http::fake([
            'site.api.espn.com/apis/site/v2/sports/basketball/nba/scoreboard*' => Http::response([
                'events' => [$this->event('401910001', [
                    ['homeAway' => 'home', 'score' => '110', 'team' => [
                        'abbreviation' => 'BKN', 'location' => 'Brooklyn', 'name' => 'Nets', 'displayName' => 'Brooklyn Nets',
                    ]],
                    ['homeAway' => 'away', 'score' => '104', 'team' => [
                        'abbreviation' => 'NY', 'location' => 'New York', 'name' => 'Knicks', 'displayName' => 'New York Knicks',
                    ]],
                ])],
            ], 200),
            'site.api.espn.com/apis/site/v2/sports/basketball/nba/summary*' => Http::response([
                'pickcenter' => [['spread' => -4.5, 'overUnder' => 220.5]],
            ], 200),
        ]);

        $file = $this->uploadFile('nba_day.csv', "Team,Foe,Date,TScore,FScore,SU,ATS,OULINE,OUATS,RVNG\nNew Jersey,New York,12/31/26,0,0,Z,Z,0,Z,Z0\n");
        $preview = app(SportScheduleBuilderService::class)->preview(
            'nba',
            source: 'upload',
            files: [$file],
            fillEspn: true
        );
        $this->assertSame('-4.5', $preview['rows'][0]['Line']);
        $this->assertSame('220.5', $preview['rows'][0]['OULine']);
        $this->assertSame('110', $preview['rows'][0]['TScore']);
        $this->assertSame('espn', $preview['rows'][0]['source']);
    }

    public function test_preview_api_accepts_nba_upload(): void
    {
        $admin = new User;
        $admin->id = 1;
        $admin->privilege = 'Admin';

        $file = $this->uploadFile('nba_logs.csv', "Team,Foe,Date,TScore,FScore,SU,ATS,OULINE,OUATS,RVNG\nAtlanta,New Jersey,10/23/24,120,116,W,L,224,O,Y3\n");

        $this->actingAs($admin)
            ->post('/api/v1/cbb-schedule-builder/preview', [
                'sport' => 'nba',
                'source' => 'upload',
                'fill_espn' => '0',
                'files' => [$file],
            ])
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.mode', 'upload')
            ->assertJsonPath('data.rows.0.Team', 'Atlanta')
            ->assertJsonPath('data.rows.0.OULine', '224');
    }

    private function uploadFile(string $name, string $contents): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $contents);
    }

    /**
     * @param  list<array<string, mixed>>  $competitors
     * @return array<string, mixed>
     */
    private function event(string $id, array $competitors, bool $neutral = false): array
    {
        return [
            'id' => $id,
            'competitions' => [[
                'neutralSite' => $neutral,
                'competitors' => $competitors,
            ]],
        ];
    }
}
