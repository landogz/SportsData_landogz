<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginsController extends Controller
{
    public function index()
    {
        try {
            $margins = DB::table('margins')
                ->leftJoin('teams as main_team', 'margins.team_id', '=', 'main_team.team_id')
                ->leftJoin('teams as opposite_team', 'margins.opposite_team_id', '=', 'opposite_team.team_id')
                ->select('margins.*', 'main_team.team_name as main_team_name', 'main_team.logo as main_team_logo', 'opposite_team.team_name as opposite_team_name', 'opposite_team.logo as opposite_team_logo')
                ->where('margins.sport', (str_contains(request()->url(), 'nfl4') || str_contains(request()->header('referer'), 'nfl4')) ? 'NFL' : 'CFB')
                ->orderBy('margins.id', 'desc')
                ->get();
        } catch (\Exception $e) {
            \Log::error('Margins index error: ' . $e->getMessage());
            return '<div class="alert alert-danger">Error loading margins: ' . $e->getMessage() . '</div>';
        }

        $output = '';
        
        if ($margins->count() > 0) {
            $output .= '<div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Main Team</th>
                            <th>Logo Displayed</th>
                            <th>Title</th>
                            <th>Synopsis</th>
                            <th>Result</th>
                            <th>Rating</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>';
            
            foreach ($margins as $margin) {
                // Result image based on status
                $resultImage = '';
                switch($margin->result) {
                    case 'Win':
                        $resultImage = '<img src="img/adds/money.png" alt="Win" style="width: 24px; height: 24px;">';
                        break;
                    case 'Loss':
                        $resultImage = '<img src="img/adds/trash.png" alt="Loss" style="width: 24px; height: 24px;">';
                        break;
                    case 'Rain':
                        $resultImage = '<img src="img/adds/rain.png" alt="Rain" style="width: 24px; height: 24px;">';
                        break;
                    case 'Rain1':
                        $resultImage = '<img src="img/adds/rain1.png" alt="Rain1" style="width: 24px; height: 24px;">';
                        break;
                    case 'Push':
                        $resultImage = '<img src="img/adds/push.png" alt="Push" style="width: 24px; height: 24px;">';
                        break;
                    case 'Ghost':
                        $resultImage = '<img src="img/adds/ghost.png" alt="Ghost" style="width: 24px; height: 24px;">';
                        break;
                    default:
                        $resultImage = '<img src="img/adds/null.png" alt="Unknown" style="width: 24px; height: 24px;">';
                }
                
                // Rating display
                $ratingDisplay = '';
                switch($margin->rating) {
                    case '1':
                        $ratingDisplay = '<span class="badge bg-warning">1 Star</span>';
                        break;
                    case '2':
                        $ratingDisplay = '<span class="badge bg-success">2 Stars</span>';
                        break;
                    case 'Pass':
                        $ratingDisplay = '<span class="badge bg-info">Pass</span>';
                        break;
                    default:
                        $ratingDisplay = '<span class="badge bg-light text-dark">' . ($margin->rating ?? 'N/A') . '</span>';
                }
                
                // Main team display with logo
                $mainTeamDisplay = '';
                if ($margin->main_team_logo && $margin->main_team_logo !== '') {
                    $mainTeamDisplay = '<div class="d-flex align-items-center">
                        <img src="' . asset($margin->main_team_logo) . '" alt="' . ($margin->main_team_name ?? 'Team') . '" style="width: 24px; height: 24px; margin-right: 8px;">
                        <span>' . ($margin->main_team_name ?? 'Unknown Team') . '</span>
                    </div>';
                } else {
                    $mainTeamDisplay = ($margin->main_team_name ?? 'Unknown Team');
                }

                // Opposite team display with logo
                $oppositeTeamDisplay = '';
                if ($margin->opposite_team_logo && $margin->opposite_team_logo !== '') {
                    $oppositeTeamDisplay = '<div class="d-flex align-items-center">
                        <img src="' . asset($margin->opposite_team_logo) . '" alt="' . ($margin->opposite_team_name ?? 'Team') . '" style="width: 24px; height: 24px; margin-right: 8px;">
                        <span>' . ($margin->opposite_team_name ?? 'Unknown Team') . '</span>
                    </div>';
                } else {
                    $oppositeTeamDisplay = ($margin->opposite_team_name ?? 'Unknown Team');
                }
                
                $output .= '<tr>
                    <td>' . $mainTeamDisplay . '</td>
                    <td>' . $oppositeTeamDisplay . '</td>
                    <td>' . ($margin->text1 ?? '') . '</td>
                    <td>' . strip_tags(substr($margin->text2, 0, 100)) . (strlen($margin->text2) > 100 ? '...' : '') . '</td>
                    <td>' . $resultImage . '</td>
                    <td>' . $ratingDisplay . '</td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1" onclick="editMargin(' . $margin->id . ')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteMargin(' . $margin->id . ')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>';
            }
            
            $output .= '</tbody>
                </table>
            </div>';
        } else {
            $output = '<div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>
                No margins found. Add your first margin using the form above.
            </div>';
        }
        
        return $output;
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'team_id' => 'required|integer',
                'opposite_team_id' => 'required|integer',
                'text1' => 'nullable|string|max:255',
                'text2' => 'nullable|string',
                'result' => 'required|string|in:Win,Loss,Rain,Rain1,Push,Ghost',
                'rating' => 'required|string|in:1,2,Pass'
            ]);

            $margin = DB::table('margins')->insert([
                'team_id' => $validated['team_id'],
                'opposite_team_id' => $validated['opposite_team_id'],
                'text1' => $validated['text1'],
                'text2' => $validated['text2'],
                'result' => $validated['result'],
                'rating' => $validated['rating'],
                'sport' => (str_contains(request()->url(), 'nfl4') || str_contains(request()->header('referer'), 'nfl4')) ? 'NFL' : 'CFB',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Margin added successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add margin: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $margin = DB::table('margins')->where('id', $id)->first();
            
            if (!$margin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Margin not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'margin' => $margin
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch margin: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'team_id' => 'required|integer',
                'opposite_team_id' => 'required|integer',
                'text1' => 'nullable|string|max:255',
                'text2' => 'nullable|string',
                'result' => 'required|string|in:Win,Loss,Rain,Rain1,Push,Ghost',
                'rating' => 'required|string|in:1,2,Pass'
            ]);

            $updated = DB::table('margins')
                ->where('id', $id)
                ->update([
                    'team_id' => $validated['team_id'],
                    'opposite_team_id' => $validated['opposite_team_id'],
                    'text1' => $validated['text1'],
                    'text2' => $validated['text2'],
                    'result' => $validated['result'],
                    'rating' => $validated['rating'],
                    'updated_at' => now()
                ]);

            if ($updated) {
                return response()->json([
                    'success' => true,
                    'message' => 'Margin updated successfully!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No changes made or margin not found'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update margin: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = DB::table('margins')->where('id', $id)->delete();
            
            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Margin deleted successfully!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Margin not found'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete margin: ' . $e->getMessage()
            ], 500);
        }
    }
}
