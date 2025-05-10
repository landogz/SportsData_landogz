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
