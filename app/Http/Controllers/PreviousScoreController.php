<?php

namespace App\Http\Controllers;

use App\Models\PreviousScore;
use Illuminate\Http\Request;

class PreviousScoreController extends Controller
{
    // ✅ Fetch all records
    public function index()
    {
        $scores = PreviousScore::orderBy('game_date', 'desc')->get();
        return response()->json($scores);
    }

    // ✅ Fetch single record for editing
    public function edit($id)
    {
        $score = PreviousScore::findOrFail($id);
        return response()->json($score);
    }

    // ✅ Update record
    public function update(Request $request, $id)
    {
        $score = PreviousScore::findOrFail($id);

        $score->update($request->only([
            'event_id',
            'team_id',
            'team_name',
            'game_date',
            'su',
            'pf_pa',
            'line',
            'role',
            'ou',
            'rvng',
        ]));

        return response()->json(['message' => 'Previous score updated successfully.']);
    }
}
