-- ---------------------------------------------------------------------------
-- Local stand-in for the Picks database (sports_db connection)
--
-- The real tables live on RDS sportsdatadb-2, which accepts port 3306 only
-- from servers carrying the ec2-rds-2 security group - so no laptop reaches
-- it, with or without a password, and a dump has to be taken on the app
-- server. This file lets the Picks and Marquee work go ahead without one.
--
-- EVERY ROW BELOW IS INVENTED. The capper names are real - they are the
-- eighteen people behind the thirty-eight spellings in
-- romper_marquee_indications.capper - but every pick, price, line, star
-- rating and result here was made up to give the tables a realistic shape.
-- Do not quote a number from this file to anyone.
--
-- The columns are the union of what two things read, so code written against
-- the fixture runs unchanged against the real database:
--   app/Repositories/Picks/PicksRepository.php and PicksGradingRepository.php
--   the picks.php / picks-api.php drafts (which call the table picks2; this
--   repo and config/picks.php both call it picks, so that is the name here)
--
-- Run:  mysql -h127.0.0.1 -uroot < database/manual/picks_fixture.sql
-- Then point SPORTS_DB_* in .env at the sportsdatadb database it creates.
-- ---------------------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `sportsdatadb`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `sportsdatadb`;

-- ---------------------------------------------------------------------------
-- ecappers - the handicappers, and the reason this fixture exists.
--
-- romper_marquee_indications.capper is free text: 38 spellings, 11 rows
-- naming nobody, and short forms that cannot be resolved by machine ("kevin"
-- is either Kevin Thomas or Kevin Rogers; "rob" is either Rob V or Robbie
-- Gainous). ecapper_id is the key those spellings have to be mapped onto
-- before the Marquee can pay anybody.
-- ---------------------------------------------------------------------------
DROP TABLE IF EXISTS `ecappers`;
CREATE TABLE `ecappers` (
  `ecapper_id` varchar(32) NOT NULL,
  `name_text`  varchar(100) DEFAULT NULL,
  `photo_uri`  varchar(255) DEFAULT NULL,
  `photo_lrg`  varchar(255) DEFAULT NULL,
  `short_text` varchar(255) DEFAULT NULL,
  `bio_text`   text,
  PRIMARY KEY (`ecapper_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- photo_uri holds the real file under public/img/headshots/, because that is
-- what reads it: PicksRepository selects `e.photo_uri as expert_photo`, and
-- RomperMarqueeExpertsService::headshotPath() passes a value through unchanged
-- when it already starts with "/". So these paths resolve on a local server.
--
-- Five are confirmed by config/romper_marquee.php purchase_special, which
-- already pins a file to a capper - James Patrick, Rob Vinciletti, Damian
-- Sosh, Dionne D'Amico and Brian Bitler. That config is also where the full
-- name "Rob Vinciletti" comes from; the Marquee ledger only ever says "rob v".
--
-- The rest are matched from the filenames in public/img/headshots and are a
-- guess, reasonable but unconfirmed: feist.png, kthomas-sm.jpg,
-- kevinrogers.jpg, jdamico.png, Nellys_sm.png, rocketman_sm.jpg,
-- louLacerna.jpg, DocSports.jpg, cd.jpg, mfsports_sm.png, MLC_sm.png.
-- Check them against the real ecappers rows when the dump arrives.
--
-- Vic King and Robbie Gainous have no file in that folder, so they carry NULL
-- rather than a path that would 404.
INSERT INTO `ecappers` (`ecapper_id`, `name_text`, `photo_uri`, `photo_lrg`, `short_text`, `bio_text`) VALUES
  ('jimfeist',      'Jim Feist',          '/img/headshots/feist.png',          '/img/headshots/feist.png',          'Sides and totals, all four majors.',     'Placeholder biography for the local fixture.'),
  ('kevinthomas',   'Kevin Thomas',       '/img/headshots/kthomas-sm.jpg',     '/img/headshots/kthomas-sm.jpg',     'College football and basketball sides.', 'Placeholder biography for the local fixture.'),
  ('kevinrogers',   'Kevin Rogers',       '/img/headshots/kevinrogers.jpg',    '/img/headshots/kevinrogers.jpg',    'NBA totals.',                            'Placeholder biography for the local fixture.'),
  ('brianbitler',   'Brian Bitler',       '/img/headshots/bitler.png',         '/img/headshots/bitler.png',         'NFL sides.',                             'Placeholder biography for the local fixture.'),
  ('damiansosh',    'Damian Sosh',        '/img/headshots/ds_sm.jpg',          '/img/headshots/ds_sm.jpg',          'Early-week college numbers.',            'Placeholder biography for the local fixture.'),
  ('robv',          'Rob Vinciletti',     '/img/headshots/rvinci_sm.png',      '/img/headshots/rvinci_sm.png',      'Totals across the board.',               'Placeholder biography for the local fixture.'),
  ('robbiegainous', 'Robbie Gainous',     NULL,                                NULL,                                'NFL and college football.',              'Placeholder biography for the local fixture.'),
  ('nelly',         'Nelly',              '/img/headshots/Nellys_sm.png',      '/img/headshots/Nellys_sm.png',      'NBA sides and player angles.',           'Placeholder biography for the local fixture.'),
  ('cdsports',      'CD Sports',          '/img/headshots/cd.jpg',             '/img/headshots/cd.jpg',             'Service plays, all sports.',             'Placeholder biography for the local fixture.'),
  ('mattfargo',     'Matt Fargo',         '/img/headshots/mfsports_sm.png',    '/img/headshots/mfsports_sm.png',    'Totals specialist.',                     'Placeholder biography for the local fixture.'),
  ('jamespatrick',  'James Patrick',      '/img/headshots/jamesp.png',         '/img/headshots/jamesp.png',         'NFL sides and teasers.',                 'Placeholder biography for the local fixture.'),
  ('rocketman',     'Rocketman',          '/img/headshots/rocketman_sm.jpg',   '/img/headshots/rocketman_sm.jpg',   'College basketball.',                    'Placeholder biography for the local fixture.'),
  ('biglou',        'Big Lou',            '/img/headshots/louLacerna.jpg',     '/img/headshots/louLacerna.jpg',     'NFL underdogs.',                         'Placeholder biography for the local fixture.'),
  ('dionnedamico',  'Dionne D''Amico',    '/img/headshots/ddamico-sm.jpg',     '/img/headshots/ddamico-sm.jpg',     'NBA and WNBA.',                          'Placeholder biography for the local fixture.'),
  ('joedamico',     'Joe D''Amico',       '/img/headshots/jdamico.png',        '/img/headshots/jdamico.png',        'Baseball and college football.',         'Placeholder biography for the local fixture.'),
  ('docsports',     'Doc Sports',         '/img/headshots/DocSports.jpg',      '/img/headshots/DocSports.jpg',      'Long-running service, all majors.',      'Placeholder biography for the local fixture.'),
  ('vicking',       'Vic King',           NULL,                                NULL,                                'NFL and college sides.',                 'Placeholder biography for the local fixture.'),
  ('marclawrence',  'Marc Lawrence',      '/img/headshots/MLC_sm.png',         '/img/headshots/MLC_sm.png',         'Situational angles and trends.',         'Placeholder biography for the local fixture.');

-- ---------------------------------------------------------------------------
-- picks
--
-- The two drafts filter on is_released = 'Y', is_expired = 0, active_date in
-- the past and expiration_date in the future, so the dates below are written
-- relative to NOW(). Re-run this file and the board is live again, rather
-- than every row ageing out of the query a day after it was written.
-- ---------------------------------------------------------------------------
DROP TABLE IF EXISTS `picks`;
CREATE TABLE `picks` (
  `pick_id`           int unsigned NOT NULL AUTO_INCREMENT,
  `ecapper_id`        varchar(32) DEFAULT NULL,
  `title`             varchar(255) DEFAULT NULL,
  `teaser`            text,
  `sport`             varchar(16) DEFAULT NULL,
  `league_id`         varchar(16) DEFAULT NULL,
  `ticket_type`       tinyint DEFAULT '1' COMMENT '1 = SOLO, 2 = MULTI',
  `group_key`         varchar(40) DEFAULT NULL COMMENT 'MULTI tickets share one',
  `created_date`      datetime DEFAULT NULL,
  `active_date`       datetime DEFAULT NULL COMMENT 'when the pick goes on sale',
  `expiration_date`   datetime DEFAULT NULL COMMENT 'when it locks',
  `event_datetime`    datetime DEFAULT NULL COMMENT 'game time',
  `event_id`          varchar(32) DEFAULT NULL,
  `rot_id`            varchar(16) DEFAULT NULL,
  `price`             decimal(8,2) DEFAULT '0.00',
  `rating_type`       varchar(32) DEFAULT NULL,
  `rating_number`     tinyint DEFAULT '0',
  `tplay_designation` varchar(32) DEFAULT NULL,
  `tplay_title`       varchar(64) DEFAULT NULL,
  `team_name`         varchar(64) DEFAULT NULL,
  `selected_element`  varchar(32) DEFAULT NULL COMMENT 'side / total / ml',
  `element_value`     varchar(16) DEFAULT NULL COMMENT 'the number played',
  `side`              varchar(16) DEFAULT NULL,
  `juice`             varchar(16) DEFAULT NULL,
  `score`             varchar(32) DEFAULT NULL,
  `profit`            decimal(8,2) DEFAULT NULL,
  `outcome_wl`        varchar(8) DEFAULT NULL COMMENT 'W / L / P, null until graded',
  `is_done`           tinyint DEFAULT '0',
  `is_expired`        tinyint DEFAULT '0',
  `is_released`       char(1) DEFAULT 'N',
  PRIMARY KEY (`pick_id`),
  KEY `picks_ecapper_id_index` (`ecapper_id`),
  KEY `picks_active_date_index` (`active_date`),
  KEY `picks_sport_index` (`sport`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Live board: on sale now, locking between two hours and three days out.
INSERT INTO `picks`
  (`ecapper_id`, `title`, `teaser`, `sport`, `league_id`, `ticket_type`, `group_key`,
   `created_date`, `active_date`, `expiration_date`, `event_datetime`, `event_id`, `rot_id`,
   `price`, `rating_type`, `rating_number`, `tplay_designation`, `tplay_title`,
   `team_name`, `selected_element`, `element_value`, `side`, `juice`,
   `score`, `profit`, `outcome_wl`, `is_done`, `is_expired`, `is_released`)
VALUES
  ('jimfeist',     'NFL Game of the Week',        'Divisional rematch, the number has not caught up to the injury news.', 'NFL',    'NFL',    1, NULL, NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 6 HOUR,  NOW() + INTERVAL 2 HOUR,  NOW() + INTERVAL 2 HOUR,  'EV10001', '331', 95.00,  'Star',     5, '10 Star', 'Game of the Week', 'Kansas City',  'side',  '-3.5',  'home', '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('kevinthomas',  'CFB Saturday Side',           'Line opened short and has gone the wrong way all week.',               'NCAAFB', 'NCAAFB', 1, NULL, NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 3 HOUR,  NOW() + INTERVAL 1 DAY,   NOW() + INTERVAL 1 DAY,   'EV10002', '217', 50.00,  'Star',     4, NULL,      NULL,               'Texas A&M',    'side',  '+6',    'away', '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('brianbitler',  'NFL Sunday Total',            'Both defences travelled badly; the total has not moved.',              'NFL',    'NFL',    1, NULL, NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 2 HOUR,  NOW() + INTERVAL 2 DAY,   NOW() + INTERVAL 2 DAY,   'EV10003', '345', 40.00,  'Star',     3, NULL,      NULL,               'Buffalo',      'total', 'u44.5', NULL,   '-105', NULL, NULL, NULL, 0, 0, 'Y'),
  ('nelly',        'NBA Side of the Night',       'Back-to-back on the road, rest edge the market is ignoring.',          'NBA',    'NBA',    1, NULL, NOW() - INTERVAL 8 HOUR, NOW() - INTERVAL 1 HOUR, NOW() + INTERVAL 4 HOUR,  NOW() + INTERVAL 4 HOUR,  'EV10004', '512', 35.00,  'Star',     3, NULL,      NULL,               'Denver',       'side',  '-4',    'home', '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('damiansosh',   'Early Week College Number',   'Posted before the public gets to it.',                                 'NCAABB', 'NCAABB', 1, NULL, NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 1 DAY,   NOW() + INTERVAL 3 DAY,   NOW() + INTERVAL 3 DAY,   'EV10005', '728', 25.00,  'Unit',     2, NULL,      NULL,               'Gonzaga',      'side',  '-8.5',  'home', '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('mattfargo',    'Totals Play of the Day',      'Pace numbers disagree with the posted total by four points.',          'NBA',    'NBA',    1, NULL, NOW() - INTERVAL 6 HOUR, NOW() - INTERVAL 30 MINUTE, NOW() + INTERVAL 5 HOUR, NOW() + INTERVAL 5 HOUR, 'EV10006', '524', 30.00,  'Star',     4, NULL,      NULL,               'Sacramento',   'total', 'o231',  NULL,   '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('biglou',       'Underdog of the Week',        'Getting two scores at home off a short week.',                         'NFL',    'NFL',    1, NULL, NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 5 HOUR,  NOW() + INTERVAL 2 DAY,   NOW() + INTERVAL 2 DAY,   'EV10007', '359', 45.00,  'Star',     4, '4 Star',  'Dog of the Week',  'Carolina',     'side',  '+9.5',  'home', '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('docsports',    'NHL Side',                    'Goaltending matchup is the whole play here.',                          'NHL',    'NHL',    1, NULL, NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 4 HOUR,  NOW() + INTERVAL 6 HOUR,  NOW() + INTERVAL 6 HOUR,  'EV10008', '611', 20.00,  'Unit',     2, NULL,      NULL,               'Tampa Bay',    'ml',    '-135',  'away', '-135', NULL, NULL, NULL, 0, 0, 'Y'),
  ('vicking',      'CFB Conference Total',        'Two run-first offences, clock bleeds all afternoon.',                  'NCAAFB', 'NCAAFB', 1, NULL, NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 2 HOUR,  NOW() + INTERVAL 1 DAY,   NOW() + INTERVAL 1 DAY,   'EV10009', '233', 25.00,  'Star',     3, NULL,      NULL,               'Iowa',         'total', 'u38',   NULL,   '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  -- A three-game MULTI, sharing one group_key, as picks.php groups them.
  ('cdsports',     'Saturday 3-Pack',             'Three college sides, one ticket.',                                     'NCAAFB', 'NCAAFB', 2, 'GRP-2026-SAT-01', NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 1 DAY, NOW() + INTERVAL 1 DAY, 'EV10010', '241', 120.00, 'Package', 5, '5 Star', 'Weekend Card', 'Oregon',      'side',  '-7',    'home', '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('cdsports',     'Saturday 3-Pack',             'Three college sides, one ticket.',                                     'NCAAFB', 'NCAAFB', 2, 'GRP-2026-SAT-01', NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 1 DAY, NOW() + INTERVAL 1 DAY, 'EV10011', '243', 120.00, 'Package', 5, '5 Star', 'Weekend Card', 'Alabama',     'side',  '-13.5', 'home', '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('cdsports',     'Saturday 3-Pack',             'Three college sides, one ticket.',                                     'NCAAFB', 'NCAAFB', 2, 'GRP-2026-SAT-01', NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 1 DAY, NOW() + INTERVAL 1 DAY, NOW() + INTERVAL 1 DAY, 'EV10012', '245', 120.00, 'Package', 5, '5 Star', 'Weekend Card', 'Utah',        'side',  '+2.5',  'away', '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  -- A two-game NBA MULTI.
  ('kevinrogers',  'NBA Two-Step',                'Two totals that move together.',                                       'NBA',    'NBA',    2, 'GRP-2026-NBA-07', NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 2 HOUR, NOW() + INTERVAL 3 HOUR, NOW() + INTERVAL 3 HOUR, 'EV10013', '531', 75.00, 'Package', 4, NULL, NULL,                 'Milwaukee',   'total', 'o228.5', NULL, '-110', NULL, NULL, NULL, 0, 0, 'Y'),
  ('kevinrogers',  'NBA Two-Step',                'Two totals that move together.',                                       'NBA',    'NBA',    2, 'GRP-2026-NBA-07', NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 2 HOUR, NOW() + INTERVAL 3 HOUR, NOW() + INTERVAL 3 HOUR, 'EV10014', '533', 75.00, 'Package', 4, NULL, NULL,                 'Phoenix',     'total', 'u224',   NULL, '-110', NULL, NULL, NULL, 0, 0, 'Y');

-- Settled picks, so the grading side has something to read: is_done = 1,
-- is_expired = 1, outcome_wl filled. These never appear on the sale board.
INSERT INTO `picks`
  (`ecapper_id`, `title`, `teaser`, `sport`, `league_id`, `ticket_type`, `group_key`,
   `created_date`, `active_date`, `expiration_date`, `event_datetime`, `event_id`, `rot_id`,
   `price`, `rating_type`, `rating_number`, `tplay_designation`, `tplay_title`,
   `team_name`, `selected_element`, `element_value`, `side`, `juice`,
   `score`, `profit`, `outcome_wl`, `is_done`, `is_expired`, `is_released`)
VALUES
  ('jimfeist',     'NFL Game of the Week',   'Settled.', 'NFL',    'NFL',    1, NULL, NOW() - INTERVAL 9 DAY, NOW() - INTERVAL 8 DAY, NOW() - INTERVAL 7 DAY, NOW() - INTERVAL 7 DAY, 'EV09001', '318', 95.00, 'Star', 5, '10 Star', 'Game of the Week', 'Philadelphia', 'side',  '-6',    'home', '-110', '27-17',  86.36, 'W', 1, 1, 'Y'),
  ('brianbitler',  'NFL Sunday Total',       'Settled.', 'NFL',    'NFL',    1, NULL, NOW() - INTERVAL 9 DAY, NOW() - INTERVAL 8 DAY, NOW() - INTERVAL 7 DAY, NOW() - INTERVAL 7 DAY, 'EV09002', '322', 40.00, 'Star', 3, NULL,      NULL,               'Seattle',      'total', 'o41',   NULL,   '-110', '20-24',  36.36, 'W', 1, 1, 'Y'),
  ('nelly',        'NBA Side of the Night',  'Settled.', 'NBA',    'NBA',    1, NULL, NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 4 DAY, NOW() - INTERVAL 4 DAY, NOW() - INTERVAL 4 DAY, 'EV09003', '508', 35.00, 'Star', 3, NULL,      NULL,               'Boston',       'side',  '-4.5',  'away', '-110', '98-93', -35.00, 'W', 1, 1, 'Y'),
  ('mattfargo',    'Totals Play of the Day', 'Settled.', 'NBA',    'NBA',    1, NULL, NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 4 DAY, NOW() - INTERVAL 4 DAY, NOW() - INTERVAL 4 DAY, 'EV09004', '516', 30.00, 'Star', 4, NULL,      NULL,               'Atlanta',      'total', 'o232',  NULL,   '-110', '110-118', -30.00, 'L', 1, 1, 'Y'),
  ('damiansosh',   'Early Week College',     'Settled.', 'NCAABB', 'NCAABB', 1, NULL, NOW() - INTERVAL 6 DAY, NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 5 DAY, 'EV09005', '712', 25.00, 'Unit', 2, NULL,      NULL,               'Houston',      'side',  '-11',   'home', '-110', '70-62',  -25.00, 'L', 1, 1, 'Y'),
  ('biglou',       'Underdog of the Week',   'Settled.', 'NFL',    'NFL',    1, NULL, NOW() - INTERVAL 9 DAY, NOW() - INTERVAL 8 DAY, NOW() - INTERVAL 7 DAY, NOW() - INTERVAL 7 DAY, 'EV09006', '336', 45.00, 'Star', 4, NULL,      NULL,               'New England',  'side',  '+7',    'home', '-110', '23-20',  40.91, 'W', 1, 1, 'Y'),
  ('jamespatrick', 'NFL Teaser Card',        'Settled.', 'NFL',    'NFL',    1, NULL, NOW() - INTERVAL 9 DAY, NOW() - INTERVAL 8 DAY, NOW() - INTERVAL 7 DAY, NOW() - INTERVAL 7 DAY, 'EV09007', '340', 55.00, 'Star', 3, NULL,      NULL,               'Green Bay',    'side',  '-2.5',  'away', '-110', '17-17',   0.00, 'P', 1, 1, 'Y');

-- ---------------------------------------------------------------------------
-- sport_status - PicksGradingRepository prefers this for its league list and
-- falls back to DISTINCT picks.sport when it is absent. Present here so the
-- preferred path is the one exercised locally.
-- ---------------------------------------------------------------------------
DROP TABLE IF EXISTS `sport_status`;
CREATE TABLE `sport_status` (
  `league_id`           varchar(16) NOT NULL,
  `league_abbreviation` varchar(16) DEFAULT NULL,
  `league_name`         varchar(64) DEFAULT NULL,
  PRIMARY KEY (`league_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sport_status` (`league_id`, `league_abbreviation`, `league_name`) VALUES
  ('NFL',    'NFL',    'Pro Football'),
  ('NCAAFB', 'NCAAFB', 'College Football'),
  ('NBA',    'NBA',    'Pro Basketball'),
  ('NCAABB', 'NCAABB', 'College Basketball'),
  ('MLB',    'MLB',    'Pro Baseball'),
  ('NHL',    'NHL',    'Pro Hockey');

-- ---------------------------------------------------------------------------
-- users - the picks database's own accounts table, not Laravel's.
--
-- PicksRepository joins it when it exists and takes the expert's name from
-- COALESCE(u.FirstName, e.name_text, p.ecapper_id); without it the name falls
-- back to ecappers. Both branches work, but the one that runs in production is
-- the join, so it is the one worth exercising locally. Note the column names:
-- UserId and FirstName, not the snake_case the rest of this repo uses.
--
-- UserId carries the same value as picks.ecapper_id, which is how the join
-- matches. FirstName here is the capper's display name rather than a given
-- name, which is what makes it win the COALESCE.
-- ---------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `UserId`    varchar(32) NOT NULL,
  `FirstName` varchar(64) DEFAULT NULL,
  `LastName`  varchar(64) DEFAULT NULL,
  PRIMARY KEY (`UserId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`UserId`, `FirstName`, `LastName`) VALUES
  ('jimfeist',      'Jim',     'Feist'),
  ('kevinthomas',   'Kevin',   'Thomas'),
  ('kevinrogers',   'Kevin',   'Rogers'),
  ('brianbitler',   'Brian',   'Bitler'),
  ('damiansosh',    'Damian',  'Sosh'),
  ('robv',          'Rob',     'Vinciletti'),
  ('robbiegainous', 'Robbie',  'Gainous'),
  ('nelly',         'Nelly',   NULL),
  ('cdsports',      'CD',      'Sports'),
  ('mattfargo',     'Matt',    'Fargo'),
  ('jamespatrick',  'James',   'Patrick'),
  ('rocketman',     'Rocketman', NULL),
  ('biglou',        'Lou',     'Lacerna'),
  ('dionnedamico',  'Dionne',  'D''Amico'),
  ('joedamico',     'Joe',     'D''Amico'),
  ('docsports',     'Doc',     'Sports'),
  ('vicking',       'Vic',     'King'),
  ('marclawrence',  'Marc',    'Lawrence');
