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
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="min-width: 40px;">+</th>
                        <th class="text-center" style="min-width: 120px;">Main Team</th>
                        <th class="text-center" style="min-width: 60px;">Rot #</th>
                        <th class="text-center" style="min-width: 120px;">Logo Displayed</th>
                        <th class="text-center" style="min-width: 80px;">Result</th>
                        <th class="text-center" style="min-width: 80px;">Rating</th>
                        <th class="text-center" style="min-width: 80px;">Active</th>
                        <th class="text-center" style="min-width: 100px;">Double Top</th>
                        <th class="text-center" style="min-width: 100px;">Actions</th>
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
                        $resultImage = '';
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
                
                // Logo Displayed team display with logo
                $logoDisplayedTeam = '';
                if ($margin->logo) {
                    $logoTeam = DB::table('teams')->where('team_id', $margin->logo)->first();
                    if ($logoTeam) {
                        if ($logoTeam->logo && $logoTeam->logo !== '') {
                            $logoDisplayedTeam = '<div class="d-flex align-items-center">
                                <img src="' . asset($logoTeam->logo) . '" alt="' . ($logoTeam->team_name ?? 'Team') . '" style="width: 24px; height: 24px; margin-right: 8px;">
                                <span>' . ($logoTeam->team_name ?? 'Unknown Team') . '</span>
                            </div>';
                        } else {
                            $logoDisplayedTeam = ($logoTeam->team_name ?? 'Unknown Team');
                        }
                    } else {
                        $logoDisplayedTeam = 'Team not found';
                    }
                } else {
                    $logoDisplayedTeam = 'Not set';
                }

            $output .= '<tr class="align-middle">
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary expand-btn" onclick="toggleDetails(' . $margin->id . ')" title="Show Details">
                        <i class="fas fa-plus" id="icon-' . $margin->id . '"></i>
                    </button>
                </td>
                <td class="text-center">' . $mainTeamDisplay . '</td>
                <td class="text-center"><span class="badge bg-secondary">' . e($margin->rot1 ?? 'N/A') . '</span></td>
                <td class="text-center">' . $logoDisplayedTeam . '</td>
                <td class="text-center">' . $resultImage . '</td>
                <td class="text-center">' . $ratingDisplay . '</td>
                <td class="text-center"><input type="checkbox" class="form-check-input margin-active-toggle" data-id="' . $margin->id . '" ' . (((isset($margin->active) ? $margin->active : (isset($margin->Active) ? $margin->Active : 0)) == 1) ? 'checked' : '') . '></td>
                <td class="text-center">' . ($margin->duplicate == 1 ? '<span class="badge bg-success"><i class="fas fa-check"></i> Yes</span>' : '<span class="badge bg-secondary"><i class="fas fa-times"></i> No</span>') . '</td>
                <td class="text-center">
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-warning" onclick="editMargin(' . $margin->id . ')" title="Edit Margin" data-bs-toggle="tooltip">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteMargin(' . $margin->id . ')" title="Delete Margin" data-bs-toggle="tooltip">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            <tr id="details-' . $margin->id . '" class="details-row" style="display: none;">
                <td colspan="8" style="padding: 20px;">
                    <div class="card">
                        <div class="card-body" style="padding: 20px;">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3"><i class="fas fa-users me-2"></i>Team Details</h6>
                                    <p class="mb-2"><strong>Main Team:</strong> ' . $mainTeamDisplay . '</p>
                                    <p class="mb-2"><strong>Rot #:</strong> <span class="badge bg-secondary">' . e($margin->rot1 ?? 'N/A') . '</span></p>
                                    <p class="mb-2"><strong>Title:</strong> ' . e($margin->text1 ?? 'N/A') . '</p>
                                    <p class="mb-2"><strong>Synopsis:</strong> ' . strip_tags(substr($margin->text2 ?? '', 0, 200)) . ((isset($margin->text2) && strlen(strip_tags($margin->text2)) > 200) ? '...' : '') . '</p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-success mb-3"><i class="fas fa-handshake me-2"></i>Opposite Team Details</h6>
                                    <p class="mb-2"><strong>Opposite Team:</strong> ' . $oppositeTeamDisplay . '</p>
                                    <p class="mb-2"><strong>Rot #:</strong> <span class="badge bg-secondary">' . e($margin->rot2 ?? 'N/A') . '</span></p>
                                    <p class="mb-2"><strong>Title Opposite Team:</strong> ' . e($margin->text3 ?? 'N/A') . '</p>
                                    <p class="mb-2"><strong>Synopsis Opposite Team:</strong> ' . strip_tags(substr($margin->text4 ?? '', 0, 200)) . ((isset($margin->text4) && strlen(strip_tags($margin->text4)) > 200) ? '...' : '') . '</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>';
            }
            
            $output .= '</tbody>
                </table>
            </div>';
        } else {
            $output = '<div class="alert alert-info text-center py-4">
                <div class="d-flex flex-column align-items-center">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <h5 class="mb-2">No Margins Found</h5>
                    <p class="mb-0 text-muted">Start by adding your first margin using the form above.</p>
                </div>
            </div>';
        }
        
        return $output;
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'team_id' => 'required|integer',
                'opposite_team_id' => 'nullable|integer',
                'rot1' => 'nullable|string|max:20',
                'rot2' => 'nullable|string|max:20',
                'text1' => 'nullable|string|max:255',
                'text2' => 'nullable|string',
                'text3' => 'nullable|string|max:255',
                'text4' => 'nullable|string',
                'logo' => 'nullable|integer',
                'duplicate' => 'nullable|integer|in:0,1',
                'result' => 'nullable|string|in:Win,Loss,Rain,Rain1,Push,Ghost',
                'rating' => 'required|string|in:1,2,Pass',
                'active' => 'nullable|integer|in:0,1'
            ]);

            $margin = DB::table('margins')->insert([
                'team_id' => $validated['team_id'],
                'opposite_team_id' => $validated['opposite_team_id'],
                'rot1' => $validated['rot1'] ?? null,
                'rot2' => $validated['rot2'] ?? null,
                'text1' => $validated['text1'],
                'text2' => $validated['text2'],
                'text3' => $validated['text3'] ?? null,
                'text4' => $validated['text4'] ?? null,
                'logo' => $validated['logo'],
                'duplicate' => $validated['duplicate'] ?? 0,
                'result' => $validated['result'],
                'rating' => $validated['rating'],
                'Active' => $validated['active'] ?? 0,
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
                'opposite_team_id' => 'nullable|integer',
                'rot1' => 'nullable|string|max:20',
                'rot2' => 'nullable|string|max:20',
                'text1' => 'nullable|string|max:255',
                'text2' => 'nullable|string',
                'text3' => 'nullable|string|max:255',
                'text4' => 'nullable|string',
                'logo' => 'required|integer',
                'duplicate' => 'nullable|integer|in:0,1',
                'result' => 'nullable|string|in:Win,Loss,Rain,Rain1,Push,Ghost',
                'rating' => 'required|string|in:1,2,Pass',
                'active' => 'nullable|integer|in:0,1'
            ]);

            $updated = DB::table('margins')
                ->where('id', $id)
                ->update([
                    'team_id' => $validated['team_id'],
                    'opposite_team_id' => $validated['opposite_team_id'],
                    'rot1' => $validated['rot1'] ?? null,
                    'rot2' => $validated['rot2'] ?? null,
                    'text1' => $validated['text1'],
                    'text2' => $validated['text2'],
                    'text3' => $validated['text3'] ?? null,
                    'text4' => $validated['text4'] ?? null,
                    'logo' => $validated['logo'],
                    'duplicate' => $validated['duplicate'] ?? 0,
                    'result' => $validated['result'],
                    'rating' => $validated['rating'],
                    'Active' => $validated['active'] ?? 0,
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

    public function setActive(Request $request, $id)
    {
        try {
            $request->validate([
                'active' => 'required|integer|in:0,1'
            ]);

            $updated = DB::table('margins')
                ->where('id', $id)
                ->update([
                    'Active' => $request->input('active'),
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => (bool)$updated,
                'message' => $updated ? 'Active updated' : 'No changes made'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to set active: ' . $e->getMessage()
            ], 500);
        }
    }
}
