<?php

return [
	"sports_list" => array(
		'nfl' => array('sport_id' => 1, 'league_id' => 1),
		'nba' => array('sport_id' => 2, 'league_id' => 3),
		'mlb' => array('sport_id' => 3, 'league_id' => 5),
		'nhl' => array('sport_id' => 4, 'league_id' => 7),
		'cfb' => array('sport_id' => 1, 'league_id' => 2),
		'cbk' => array('sport_id' => 2, 'league_id' => 4),
		'arc' => array('sport_id' => 9, 'league_id' => 14),
		'wnba' => array('sport_id' => 2, 'league_id' => 8),
		'afl' => array('sport_id' => 1, 'league_id' => 102),
		'cfl' => array('sport_id' => 1, 'league_id' => 18),
		'golf' => array('sport_id' => 7, 'league_id' => 11),
		'box' => array('sport_id' => 6, 'league_id' => 10),
		'soc' => array('sport_id' => 5, 'league_id' => 9),
	),

	/*
	 * Date a season's real fixtures begin, keyed by league_id. Anything before
	 * it is preseason and is hidden from the 2026 pages.
	 *
	 * Marc: "we will wanna purge those games eventually - I assumed you were
	 * using them to test". The feed carries preseason like any other fixture,
	 * so deleting the rows is pointless - store:upcoming_events re-inserts them
	 * within five minutes. Hiding them at the query is what actually holds.
	 *
	 * null keeps every fixture visible. Set a date to hide the preseason:
	 *   1 (NFL) => '2026-09-09'   the regular season opener, where Marc's
	 *                             authored list also begins
	 *   2 (CFB) => left null      CFB genuinely starts in late August, so
	 *                             there is no equivalent boundary to draw
	 *                             without Marc saying where it falls
	 */
	'season_opens' => [
		1 => null,
		2 => null,
	],
];