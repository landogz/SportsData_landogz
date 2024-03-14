
@php
    use Carbon\Carbon;
@endphp

   <style>
        /* CSS styling */
        body {
            font-family: Arial, sans-serif;
        }
        #odds-details {
            text-align: left;
        }
        pre {
            white-space: pre-wrap;
            font-family: Courier New, monospace;
        }

    </style>
@php

$formattedDate = date("m.d.y", strtotime($selected_date));
    // Define a custom comparison function for sorting by rot number
    function sortByRot($a, $b) {
        // Extract the rot numbers from the objects
        $rotA = $a[0]->rot;
        $rotB = $b[0]->rot;

        // Compare the rot numbers and return the result
        return $rotA - $rotB;
    }

    // Sort the odds array using the sortByRot function
    usort($odds, 'sortByRot');


// para to sa NBA
    function createTableHeader($team_name_width,$test) {
        return sprintf("%-{$team_name_width}s Open     Current  GLine   (1st HL)  1HSc    FScore   ATS\n", $test);
    }

    function createTableRow($data, $team_name_width) {
        return sprintf("%-{$team_name_width}s %-8s %-8s %-7s %-10s %-7s %-8s %-6s\n",
                        $data['team'],
                        $data['open'],
                        $data['current'],
                        $data['mline'],
                        $data['1st_hl'],
                        $data['1hsc'],
                        $data['fscore'],
                        $data['ats']);
    }

    $event_date_formatted = Carbon::now()->toDateString();
    $msg = "\n\n";
    $msg .= "NHL          " . $formattedDate . "\n\n";

    $max_team_name_length = 0;

    foreach ($odds as $odd) {
        if ($odd[0]->sportsbook_id == 52 || $odd[0]->sportsbook_id == 158 && $odd[0]->league_id == 7) {
            foreach ($odd as $odd_team_data) {
                $team_name_length = strlen($odd_team_data->rot . ' ' . $odd_team_data->team_name);
                if ($team_name_length > $max_team_name_length) {
                    $max_team_name_length = $team_name_length;
                }
            }
        }
    }

   $selectedDates = Carbon::parse($selected_date);
    foreach ($odds as $odd) {
        if ($odd[0]->sportsbook_id == 52 || $odd[0]->sportsbook_id == 158 && $odd[0]->league_id == 7) {
            $eventDate = Carbon::parse($odd[0]->event_date_formatted);
            $today = Carbon::now();

            if ($eventDate->isSameDay($selectedDates)) {
                $msg .= createTableHeader($max_team_name_length,$odd_team_data->time_formatted);

                foreach ($odd as $odd_team_data) {
                    $row_data = [
                        'team' => $odd_team_data->rot . ' ' . $odd_team_data->team_name,
                        'open' => ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->open_ov_un) : (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0') ? 'pk' : $odd_team_data->open_game),
                        'current' => ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->ov_un) : (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? 'pk' : $odd_team_data->game),
                        'mline' => (int)$odd_team_data->league_id == 9 && $odd_team_data->money_line == '+0' ? 'pk' : $odd_team_data->money_line,
                        '1st_hl' => ($odd_team_data->game > 0) ? substr($odd_team_data->first_half_ov_un, 1) :  (($odd_team_data->first_half_game === '+0' || $odd_team_data->first_half_game === '-0') ? 'pk' : $odd_team_data->first_half_game),
                        '1hsc' => (!is_null($odd_team_data->score_event_id) && $odd_team_data->half_time_score !== 'N/A') ? $odd_team_data->half_time_score : '',
                        'fscore' => (!is_null($odd_team_data->score_event_id) && $odd_team_data->final_score !== 'N/A') ? $odd_team_data->final_score : '',
                        'ats' => (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') ? $odd_team_data->ats : ''
                    ];

                    $msg .= createTableRow($row_data, $max_team_name_length);
                }

                $msg .= "\n\n";
            }
        }
    }


    echo '<pre>' . $msg . '</pre>';
@endphp
