<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InjuriesController extends Controller
{
    public function index()
    {
        try {
            // Check sport detection
            $currentUrl = request()->url();
            $referer = request()->header('referer');
            $isNFL = str_contains($currentUrl, 'nfl4') || str_contains($referer, 'nfl4');
            $sport = $isNFL ? 'NFL' : 'CFB';
            
            // First, let's check if the injuries table exists and has data
            $injuries = DB::table('injuries')
                ->leftJoin('teams', 'injuries.team_id', '=', 'teams.team_id')
                ->select('injuries.*', 'teams.team_name', 'teams.logo')
                ->where('injuries.sport', $sport)
                ->orderBy('injuries.id', 'desc')
                ->get();
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Injuries index error: ' . $e->getMessage());
            return '<div class="alert alert-danger">Error loading injuries: ' . $e->getMessage() . '<br>Stack trace: ' . $e->getTraceAsString() . '</div>';
        }

        $output = '';
        
        if ($injuries->count() > 0) {
            // Group injuries by team
            $groupedInjuries = $injuries->groupBy('team_name');
            
            foreach ($groupedInjuries as $teamName => $teamInjuries) {
                // Get team logo from the first injury in the group
                $firstInjury = $teamInjuries->first();
                $teamLogo = '';
                if ($firstInjury && isset($firstInjury->logo) && $firstInjury->logo) {
                    $teamLogo = '<img src="' . asset($firstInjury->logo) . '" alt="' . ($teamName ?? 'Team') . '" style="width: 24px; height: 24px; margin-right: 8px;">';
                }
                
                $output .= '<div class="card mb-3">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0">' . $teamLogo . ($teamName ?? 'Unknown Team') . ' (' . $teamInjuries->count() . ' injuries)</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 20%;">Active</th>
                                        <th style="width: 20%;">Player Name</th>
                                        <th style="width: 20%;">Position</th>
                                        <th style="width: 20%;">Status</th>
                                        <th style="width: 20%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>';
                
                foreach ($teamInjuries as $injury) {
                    $activeBadge = $injury->Active === 'yes' ? 
                        '<span class="badge bg-success">Active</span>' : 
                        '<span class="badge bg-secondary">Inactive</span>';
                    
                    // Status badge with different colors based on status
                    $statusBadge = '';
                    switch($injury->status) {
                        case 'Out':
                            $statusBadge = '<span class="badge bg-danger">Out</span>';
                            break;
                        case 'Doubtful':
                            $statusBadge = '<span class="badge bg-warning">Doubtful</span>';
                            break;
                        case 'Probable':
                            $statusBadge = '<span class="badge bg-success">Probable</span>';
                            break;
                        case 'Game Time':
                            $statusBadge = '<span class="badge bg-info">Game Time</span>';
                            break;
                        case 'Personal':
                            $statusBadge = '<span class="badge bg-secondary">Personal</span>';
                            break;
                        case 'Questions':
                            $statusBadge = '<span class="badge bg-primary">Questions</span>';
                            break;
                        case 'Unknown':
                            $statusBadge = '<span class="badge bg-dark">Unknown</span>';
                            break;
                        default:
                            $statusBadge = '<span class="badge bg-light text-dark">' . ($injury->status ?? 'N/A') . '</span>';
                    }
                    
                    $output .= '<tr>
                        <td style="width: 20%;">
                            <input type="checkbox" class="injury-active-checkbox" data-id="' . $injury->id . '" ' . ($injury->Active === 'yes' ? 'checked' : '') . ' style="transform: scale(1.5);">
                        </td>
                        <td style="width: 20%;">' . $injury->first_name . ' ' . $injury->last_name . '</td>
                        <td style="width: 20%;"><span class="badge bg-info">' . $injury->position . '</span></td>
                        <td style="width: 20%;">' . $statusBadge . '</td>
                        <td style="width: 20%;">
                            <button class="btn btn-sm btn-warning me-1" onclick="editInjury(' . $injury->id . ')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteInjury(' . $injury->id . ')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>';
                }
                
                $output .= '</tbody>
                            </table>
                        </div>
                    </div>
                </div>';
            }
        } else {
            $output = '<div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>
                No injuries found. Add your first injury using the form above.
            </div>';
        }
        
        return $output;
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'Active' => 'required|in:yes,no',
                'team_id' => 'required|integer',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'position' => 'required|string|in:QB,RB,WR,TE,OL,C,G,T,DL,DE,DT,LB,DB,CB,S,FS,SS,P,PK,K,LS,FB',
                'status' => 'required|string|in:Doubtful,Game Time,Out,Probable,Personal,Questions,Unknown'
            ]);

            $injury = DB::table('injuries')->insert([
                'Active' => $validated['Active'],
                'team_id' => $validated['team_id'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'position' => $validated['position'],
                'status' => $validated['status'],
                'sport' => (str_contains(request()->url(), 'nfl4') || str_contains(request()->header('referer'), 'nfl4')) ? 'NFL' : 'CFB',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Injury added successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add injury: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $injury = DB::table('injuries')->where('id', $id)->first();
            
            if (!$injury) {
                return response()->json([
                    'success' => false,
                    'message' => 'Injury not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'injury' => $injury
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch injury: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            // Check if this is just an Active status update
            if ($request->has('Active') && !$request->has('first_name') && !$request->has('last_name')) {
                $validated = $request->validate([
                    'Active' => 'required|in:yes,no'
                ]);

                $updated = DB::table('injuries')
                    ->where('id', $id)
                    ->update([
                        'Active' => $validated['Active'],
                        'updated_at' => now()
                    ]);
            } else {
                // Full update with all fields
                $validated = $request->validate([
                    'Active' => 'required|in:yes,no',
                    'team_id' => 'required|integer',
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'position' => 'required|string|in:QB,RB,WR,TE,OL,C,G,T,DL,DE,DT,LB,DB,CB,S,FS,SS,P,PK,K,LS,FB',
                    'status' => 'required|string|in:Doubtful,Game Time,Out,Probable,Personal,Questions,Unknown'
                ]);

                $updated = DB::table('injuries')
                    ->where('id', $id)
                    ->update([
                        'Active' => $validated['Active'],
                        'team_id' => $validated['team_id'],
                        'first_name' => $validated['first_name'],
                        'last_name' => $validated['last_name'],
                        'position' => $validated['position'],
                        'status' => $validated['status'],
                        'updated_at' => now()
                    ]);
            }

            if ($updated) {
                return response()->json([
                    'success' => true,
                    'message' => 'Injury updated successfully!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No changes made or injury not found'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update injury: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = DB::table('injuries')->where('id', $id)->delete();
            
            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Injury deleted successfully!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Injury not found'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete injury: ' . $e->getMessage()
            ], 500);
        }
    }
}
