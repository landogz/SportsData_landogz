@php
    // Determine if the team is active or not
    $isActive = $data->Active == 'yes';

    // Which id space this board stores foe / foe_play in.
    //
    // The two boards that share this partial disagree, because their
    // controllers join teams on different keys: NFL on teams.id
    // (nfl4s.team_id = teams.id) and CFB on teams.team_id. foe follows
    // whichever key its board uses, so there is no single column that is
    // right for both - the caller has to say.
    //
    // Hardcoding team_id here is what put Eastern Michigan on Seattle's
    // row: the Raiders are teams.id 96, and teams.team_id 96 is E Michigan.
    // Only the handful of NFL teams whose two ids differ can show it, which
    // is why it reads as "the 2 teams" and keeps coming back. The same fix
    // was made in the inline block of nfl4core.blade.php in Dec 2025 and
    // missed this copy, so the Series sections kept the old behaviour.
    //
    // Default stays team_id so CFB, which has always been right, does not
    // move; the NFL boards pass 'id'.
    $foeKey = $foeKey ?? 'team_id';

    // Scoped to this row's own league. A foe id handed over in the wrong
    // space can then only miss and render blank, instead of landing on a
    // real team from another sport - a blank is obviously wrong, whereas
    // "E Michigan" on an NFL row looks like data and cost Marc two reports.
    $resolveFoe = function ($value) use ($foeKey, $data) {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        return DB::table('teams')
            ->where($foeKey, $value)
            ->when(isset($data->league_id), fn ($q) => $q->where('league_id', $data->league_id))
            ->first();
    };
@endphp
<div class="nfl-container18" data-active="{{ $isActive ? 'yes' : 'no' }}">
    <div class="nfl-container19" style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            <img alt="image" src="{{ $data->logo }}" class="nfl-image1 image-left">
            <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left">{{ $data->full_team_name ?? $data->team_nickname }}</h1>
        @else
            <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                    <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">🔒</span>
                        <span class="login-text">Login Required</span>
                    </h6>
                </div>
            </a>
        @endauth
    </div>
    <div class="nfl-container20" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            <h1 class="nfl-text044">{!! $data->line !!}</h1>
        @else
            @if(!empty($data->line) && $data->line != '-' && $data->line != '')
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                    <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                        <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">🔒</span>
                            <span class="login-text">Login Required</span>
                        </h6>
                    </div>
                </a>
            @else
                <h1 class="nfl-text044">{!! $data->line !!}</h1>
            @endif
        @endauth
    </div>
    <div class="nfl-container19" style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            @if(isset($data->foe_play) && $data->foe_play)
                @php
                    // Get the foe_play team data to display logo and team_name
                    $foePlayTeam = $resolveFoe($data->foe_play);
                @endphp
                @if($foePlayTeam)
                    <img alt="image" src="{{ $foePlayTeam->logo }}" class="nfl-image1 image-left">
                    <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left">{{ $foePlayTeam->team_name ?? $foePlayTeam->team_nickname }}</h1>
                @else
                    <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left">{{ $data->foe_play }}</h1>
                @endif
            @else
                <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left"></h1>
            @endif
        @else
            @if(isset($data->foe_play) && !empty($data->foe_play) && $data->foe_play != '-' && $data->foe_play != '')
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                    <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                        <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">🔒</span>
                            <span class="login-text">Login Required</span>
                        </h6>
                    </div>
                </a>
            @else
                <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left"></h1>
            @endif
        @endauth
    </div>
    <div class="nfl-container20" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            <h1 class="nfl-text044">{!! $data->home !!}</h1>
        @else
            @if(!empty($data->home) && $data->home != '-' && $data->home != '')
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                    <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                        <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">🔒</span>
                            <span class="login-text">Login Required</span>
                        </h6>
                    </div>
                </a>
            @else
                <h1 class="nfl-text044">{!! $data->home !!}</h1>
            @endif
        @endauth
    </div>
    <div class="nfl-container23" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            <h1 class="nfl-text048">{!! $data->favs !!}</h1>
        @else
            @if(!empty($data->favs) && $data->favs != '-' && $data->favs != '')
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                    <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                        <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">🔒</span>
                            <span class="login-text">Login Required</span>
                        </h6>
                    </div>
                </a>
            @else
                <h1 class="nfl-text048">{!! $data->favs !!}</h1>
            @endif
        @endauth
    </div>
    <div class="nfl-container21" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            <h1 class="nfl-text045">{!! $data->away !!}</h1>
        @else
            @if(!empty($data->away) && $data->away != '-' && $data->away != '')
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                    <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                        <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">🔒</span>
                            <span class="login-text">Login Required</span>
                        </h6>
                    </div>
                </a>
            @else
                <h1 class="nfl-text045">{!! $data->away !!}</h1>
            @endif
        @endauth
    </div>
    <div class="nfl-container24" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            <h1 class="nfl-text052">{!! $data->dogs !!}</h1>
        @else
            @if(!empty($data->dogs) && $data->dogs != '-' && $data->dogs != '')
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                    <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                        <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">🔒</span>
                            <span class="login-text">Login Required</span>
                        </h6>
                    </div>
                </a>
            @else
                <h1 class="nfl-text052">{!! $data->dogs !!}</h1>
            @endif
        @endauth
    </div>
    <div class="nfl-container19" style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            @if($data->foe)
                @php
                    // Get the foe team data to display logo and team_name
                    $foeTeam = $resolveFoe($data->foe);
                @endphp
                @if($foeTeam)
                    <img alt="image" src="{{ $foeTeam->logo }}" class="nfl-image1 image-left">
                    <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left">{{ $foeTeam->team_name ?? $foeTeam->team_nickname }}</h1>
                @else
                    <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left">{{ $data->foe }}</h1>
                @endif
            @else
                <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left"></h1>
            @endif
        @else
            @if(!empty($data->foe) && $data->foe != '-' && $data->foe != '')
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                    <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                        <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">🔒</span>
                            <span class="login-text">Login Required</span>
                        </h6>
                    </div>
                </a>
            @else
                <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left"></h1>
            @endif
        @endauth
    </div>
    <div class="nfl-container25" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
        @auth
            @php
                $image_display = '';
                $is_image = true;
                switch ($data->status) {
                    case 'Win':
                        $image_display = 'img/adds/money.png';
                        break;
                    case 'Loss':
                        $image_display = 'img/adds/trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'img/adds/rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'img/adds/rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'img/adds/push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'img/adds/ghost.png';
                        break;
                    default:
                        $image_display = ''; // Default to line if no status
                        $is_image = false;
                        break;
                }
            @endphp
            @if($is_image)
                <img alt="image" src="{{ asset($image_display) }}" class="nfl-image1" style="width: 30px; height: 30px; object-fit: cover;">
            @else
                <h1 class="nfl-text053">{!! $image_display !!}</h1>
            @endif
        @else
            @if(!empty($data->status) && $data->status != '-' && $data->status != '')
                <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                    <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                        <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">🔒</span>
                            <span class="login-text">Login Required</span>
                        </h6>
                    </div>
                </a>
            @else
                <h1 class="nfl-text053"></h1>
            @endif
        @endauth
    </div>
</div>
