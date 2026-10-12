<?php

namespace App\Http\Controllers;

use App\Models\Leagues;
use App\Models\Sports;
use App\Models\Teams;
use App\Services\CfbHelmet\CfbHelmetService;
use App\Services\NflHelmet\NflHelmetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class TeamsController extends Controller
{
    /**
     * Folder (relative to public/) where uploaded logos are stored.
     * Matches the existing convention of paths like "img/nfllogo/WAS.png"
     * that are rendered with asset($team->logo).
     */
    private const LOGO_DIR = 'img/logos';

    public function __construct(
        protected NflHelmetService $nflHelmetService,
        protected CfbHelmetService $cfbHelmetService
    ) {
    }

    /**
     * Display a filterable, paginated listing of teams.
     */
    public function index(Request $request)
    {
        $teams = Teams::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim($request->input('q'));
                $query->where(function ($q) use ($term) {
                    $q->where('team_name', 'like', "%{$term}%")
                      ->orWhere('team_fullname', 'like', "%{$term}%")
                      ->orWhere('team_abbreviation', 'like', "%{$term}%")
                      ->orWhere('team_id', $term);
                });
            })
            ->when($request->filled('sport_id'), fn ($q) => $q->where('sport_id', $request->input('sport_id')))
            ->when($request->filled('league_id'), fn ($q) => $q->where('league_id', $request->input('league_id')))
            ->orderBy('team_id')
            ->paginate(25)
            ->appends($request->query());

        $teams->getCollection()->transform(function (Teams $team) {
            $team->setAttribute('display_logo', $this->displayLogoPath($team));

            return $team;
        });

        return view('auth.admin.teams.index', array_merge(
            compact('teams'),
            $this->lookups()
        ));
    }

    /**
     * Show the form for creating a new team.
     */
    public function create()
    {
        $team = new Teams();
        $displayLogo = null;

        return view('auth.admin.teams.create', array_merge(
            compact('team', 'displayLogo'),
            $this->lookups()
        ));
    }

    /**
     * Store a newly created team.
     */
    public function store(Request $request)
    {
        $data = $this->validateTeam($request);
        $data['logo'] = $this->resolveLogo($request, $data['team_id'] ?? null, $request->input('logo'));

        Teams::create($data);

        return redirect()->route('teams.index')
            ->with('success', 'Team added successfully.');
    }

    /**
     * Show the form for editing a team.
     */
    public function edit($id)
    {
        $team = Teams::findOrFail($id);
        $displayLogo = $this->displayLogoPath($team);

        return view('auth.admin.teams.edit', array_merge(
            compact('team', 'displayLogo'),
            $this->lookups()
        ));
    }

    /**
     * Update the specified team.
     */
    public function update(Request $request, $id)
    {
        $team = Teams::findOrFail($id);

        $data = $this->validateTeam($request);
        // Keep the current logo unless a new file is uploaded or the path field changes.
        $data['logo'] = $this->resolveLogo($request, $data['team_id'] ?? $team->team_id, $request->input('logo'), $team->logo);

        $team->update($data);

        return redirect()->route('teams.index')
            ->with('success', 'Team updated successfully.');
    }

    /**
     * Remove the specified team. (Does not delete the logo file, which may be shared.)
     * Requires the current user's password as a safety confirmation.
     */
    public function destroy(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string',
        ], [
            'password.required' => 'Your password is required to delete a team.',
        ]);

        if (! Hash::check($request->input('password'), Auth::user()->password)) {
            return redirect()->route('teams.index')
                ->with('error', 'Incorrect password. The team was not deleted.');
        }

        Teams::findOrFail($id)->delete();

        return redirect()->route('teams.index')
            ->with('success', 'Team removed successfully.');
    }

    /**
     * Public-facing image path for admin list/preview.
     * NFL/CFB use mapped helmets when available; otherwise the stored logo.
     */
    private function displayLogoPath(Teams $team): ?string
    {
        $leagueId = (int) ($team->league_id ?? 0);
        $teamId = isset($team->team_id) ? (int) $team->team_id : null;
        $name = $team->team_name ?? null;
        $abbr = $team->team_abbreviation ?? null;

        if ($leagueId === 1) {
            $helmet = $this->nflHelmetService->pathForOddsTeam($teamId, $name, $abbr);
            if ($helmet !== null) {
                return $helmet;
            }
        }

        if ($leagueId === 2) {
            $helmet = $this->cfbHelmetService->pathForOddsTeam($teamId, $name, $abbr);
            if ($helmet !== null) {
                return $helmet;
            }
        }

        $logo = $team->logo ?? null;

        return is_string($logo) && $logo !== '' ? $logo : null;
    }

    /**
     * Lookup data shared by the index/create/edit views:
     * - $sports / $leagues : full rows for building <select> options (leagues carry sport_id for cascading)
     * - $sportMap / $leagueMap : id => name maps for rendering labels in the listing
     */
    private function lookups(): array
    {
        $sports  = Sports::orderBy('sport_name')->get(['sport_id', 'sport_name']);
        $leagues = Leagues::orderBy('league_name')->get(['league_id', 'league_name', 'league_abbreviation', 'sport_id']);

        return [
            'sports'    => $sports,
            'leagues'   => $leagues,
            'sportMap'  => $sports->pluck('sport_name', 'sport_id'),
            'leagueMap' => $leagues->pluck('league_name', 'league_id'),
        ];
    }

    /**
     * Shared validation rules for create/update.
     */
    private function validateTeam(Request $request): array
    {
        return $request->validate([
            'team_id'           => 'required|integer',
            'sport_id'          => 'nullable|integer',
            'league_id'         => 'nullable|integer',
            'team_name'         => 'nullable|string|max:255',
            'team_abbreviation' => 'nullable|string|max:255',
            'team_fullname'     => 'nullable|string|max:255',
            'team_information'   => 'nullable|string|max:1000',
            'logo'              => 'nullable|string|max:255',
            'logo_file'         => 'nullable|file|mimes:png,jpg,jpeg,gif,webp,svg|max:4096',
        ], [
            'logo_file.mimes' => 'Logo must be a PNG, JPG, GIF, WEBP, or SVG file.',
            'logo_file.max'   => 'Logo may not be larger than 4 MB.',
        ]);
    }

    /**
     * Decide the value to store in the `logo` column.
     * Priority: uploaded file > manually typed path > existing/previous value.
     */
    private function resolveLogo(Request $request, $teamId, ?string $typedPath, ?string $current = null): ?string
    {
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $ext  = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'png');
            $slug = $teamId ? (string) $teamId : Str::random(6);
            $filename = 'team_' . $slug . '_' . time() . '.' . $ext;
            $dir = public_path(self::LOGO_DIR);

            // A failed move used to escape as a 500 with an empty page, which
            // says nothing to the admin who just picked a file. The usual cause
            // is the directory not being writable by the web server user —
            // deploys here cannot chmod, so the message has to name the path.
            if (! is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }

            if (! is_dir($dir) || ! is_writable($dir)) {
                throw ValidationException::withMessages([
                    'logo_file' => 'Cannot save the logo: ' . self::LOGO_DIR
                        . ' is not writable by the web server. Point "Logo path" at an existing file instead, '
                        . 'or have the server make that folder writable.',
                ]);
            }

            try {
                $file->move($dir, $filename);
            } catch (FileException $e) {
                report($e);

                throw ValidationException::withMessages([
                    'logo_file' => 'Upload failed while writing to ' . self::LOGO_DIR . ': ' . $e->getMessage(),
                ]);
            }

            return self::LOGO_DIR . '/' . $filename;
        }

        // No new file — honor a typed path if provided, else keep the current value.
        $typedPath = $typedPath !== null ? trim($typedPath) : null;

        return $typedPath !== null && $typedPath !== '' ? $typedPath : $current;
    }
}
