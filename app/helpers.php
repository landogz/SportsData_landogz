<?php

if (!function_exists('customFunction')) {
    function customFunction($team_id)
    {
         // Access the database using the DB facade
         $result = \DB::table('teams')->where('team_id', $team_id)->first();

         // Process the result or perform any database-related logic
         return $result;
    }
    function customDatabaseFunction($team_id)
    {
        // Access the database using the DB facade
        $result = \DB::table('teams')->where('team_id', $team_id)->first();

        // Process the result or perform any database-related logic
        return $result;
    }
}

// For Currency formatting
function format_money($amount, $options = []) {
    $defaults = [
        'currency' => 'USD',
        'locale' => 'en_US',
        'decimals' => 2,
        'decimal_separator' => '.',
        'thousands_separator' => ',',
        'symbol' => true
    ];

    $options = array_merge($defaults, $options);

    if ($options['symbol']) {
        $formatter = new NumberFormatter($options['locale'], NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $options['currency']);
    } else {
        return number_format(
            $amount,
            $options['decimals'],
            $options['decimal_separator'],
            $options['thousands_separator']
        );
    }
}

// Usage examples
// echo format_money(1234.56); // $1,234.56
// echo format_money(1234.56, ['currency' => 'EUR', 'locale' => 'de_DE']); // 1.234,56 €
// echo format_money(1234.56, ['symbol' => false]); // 1,234.56

if (!function_exists('nba4core_team_abbr')) {
    /**
     * 3-letter team code for NBA 4 Core (uses teams.team_abbreviation when set, e.g. NYK, SAS).
     */
    function nba4core_team_abbr($team): string
    {
        if (!$team) {
            return '';
        }
        $abbr = trim((string) ($team->team_abbreviation ?? ''));
        if ($abbr !== '') {
            $abbr = strtoupper($abbr);

            return strlen($abbr) <= 3 ? $abbr : substr($abbr, 0, 3);
        }
        $nick = trim((string) ($team->team_nickname ?? ''));
        $name = trim((string) ($team->team_name ?? ''));
        $fallback = $nick !== '' ? $nick : $name;
        if ($fallback === '') {
            return '';
        }
        $letters = preg_replace('/[^a-zA-Z]/', '', $fallback);

        return strtoupper(substr($letters, 0, 3));
    }
}
