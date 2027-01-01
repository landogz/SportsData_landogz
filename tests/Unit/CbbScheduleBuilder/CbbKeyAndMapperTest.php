<?php

namespace Tests\Unit\CbbScheduleBuilder;

use App\Services\CbbScheduleBuilder\EspnTeamMapper;
use App\Services\CbbScheduleBuilder\ScheduleRowHelper;
use Tests\TestCase;

class CbbKeyAndMapperTest extends TestCase
{
    public function test_key_has_no_spaces(): void
    {
        $this->assertSame('NOTREDAME20261101', ScheduleRowHelper::makeKey('NOTRE DAME', '11/01/26'));

        $row = ScheduleRowHelper::toExportRow([
            'team' => 'MIAMI FL',
            'date' => '11/02/26',
            'key' => 'MIAMI FL20261102',
        ]);
        $this->assertSame('MIAMI FL', $row['Team']);
        $this->assertSame('MIAMIFL20261102', $row['Key']);
    }

    public function test_mapper_does_not_collapse_different_schools(): void
    {
        $teams = [
            'FLORIDA' => 'SEC',
            'MURRAY ST' => 'MVC',
            'KENT' => 'MAC',
            'OHIO' => 'MAC',
            'SAN JOSE ST' => 'MWC',
        ];
        $mapper = new EspnTeamMapper;

        $this->assertSame(['name' => 'FLORIDA', 'edit' => true], $mapper->map('FLORIDA', $teams));
        $this->assertSame(['name' => 'ZW FLORIDA', 'edit' => false], $mapper->map('WEST FLORIDA', $teams));
        $this->assertSame(['name' => 'ZFLORIDA GULF', 'edit' => false], $mapper->map('FLORIDA GULF COAST', $teams));
        $this->assertSame(['name' => 'Campbell', 'edit' => true], $mapper->map('Campbell', ['CAMPBELL' => '']));
        $this->assertSame(['name' => 'MURRAY ST', 'edit' => true], $mapper->map('MURRAY STATE', $teams));
        $this->assertSame(['name' => 'OHIO', 'edit' => true], $mapper->map('OHIO', $teams));
        $this->assertSame(['name' => 'SAN JOSE ST', 'edit' => true], $mapper->map('SAN JOSÉ STATE', $teams));
        $this->assertFalse($mapper->map('EASTERN KENTUCKY', $teams)['edit']);
    }

    public function test_promoted_edit_teams_map_from_espn_names(): void
    {
        $teams = ['CAL BAPTIST' => 'BWS', 'SACRAMENTO ST' => 'BWS', 'UTAH VALLEY' => 'BWS', 'DENVER' => 'WCC'];
        $mapper = new EspnTeamMapper;

        $this->assertSame(['name' => 'CAL BAPTIST', 'edit' => true], $mapper->map('California Baptist', $teams));
        $this->assertSame(['name' => 'Sacramento St', 'edit' => true], $mapper->map('Sacramento State', $teams));
        $this->assertSame(['name' => 'UTAH VALLEY', 'edit' => true], $mapper->map('Utah Valley', $teams));
        $this->assertSame(['name' => 'DENVER', 'edit' => true], $mapper->map('Denver', $teams));
    }
    public function test_format_35_row_matches_cb_35_layout(): void
    {
        $svc = app(\App\Services\CbbScheduleBuilder\CbbScheduleBuilderService::class);
        $m = new \ReflectionMethod($svc, 'to35Cells');
        $m->setAccessible(true);
        $cells = $m->invoke($svc, [
            'team' => 'NOTRE DAME',
            'foe' => 'VILLANOVA',
            'date' => '11/01/26',
            'site' => 'N',
            'line' => 7.5,
            'ou_line' => 145.5,
            't_score' => 74,
            'f_score' => 72,
            't_conf' => 'ACC',
            'f_conf' => 'BES',
            'key' => 'NOTREDAME20261101',
        ]);

        $this->assertSame([
            'NOTRE DAME', 'VILLANOVA', '11/1/2026', '7.5', 'N', '74', '72',
            'True', 'True', '???', '???', 'NOTRE DAME20261101', 'True', '', '', '0', '0',
            '145.5',
        ], $cells);
    }

    public function test_dump_round_trip_keeps_ou_145_5(): void
    {
        $path = base_path('docs/samples/cbb-2026/CB-NEW_4.txt');
        $this->assertFileExists($path);
        $parser = app(\App\Services\CbbScheduleBuilder\MarcDumpParser::class);
        $rows = $parser->parse((string) file_get_contents($path), []);
        $row = null;
        foreach ($rows as $candidate) {
            if (($candidate['team'] ?? '') === 'VILLANOVA' && ($candidate['foe'] ?? '') === 'NOTRE DAME') {
                $row = $candidate;
                break;
            }
        }
        $this->assertNotNull($row);
        $this->assertEquals(145.5, $row['ou_line']);
        $this->assertSame('145.5', $row['dump_35'][17] ?? null);

        $svc = app(\App\Services\CbbScheduleBuilder\CbbScheduleBuilderService::class);
        $m = new \ReflectionMethod($svc, 'to35Cells');
        $m->setAccessible(true);
        $cells = $m->invoke($svc, $row);
        $this->assertCount(18, $cells);
        $this->assertSame('145.5', $cells[17]);

        $preview = new \ReflectionMethod($svc, 'to35PreviewRow');
        $preview->setAccessible(true);
        $out = $preview->invoke($svc, $row);
        $this->assertSame('145.5', $out['OULine']);
    }
}
