{{--
    Merged game card (Marc's one-table layout) — the SITE/FOE game log and the
    schedule box rebuilt as ONE continuous table, keeping Marc's own columns
    (SITE/FOE · DATE · SU · PF-PA · LINE · ROLE · OU · RVNG). Played games are
    filled; a slim NEXT divider marks this week (with the last meeting inline);
    the rest of the schedule flows below with just date + revenge.

    Replaces the old `.foe-merged` block (`<table class="table_ou">` + the
    `_series_slider` include). Reads the same data those two used:

      $teamStats   this team's game rows (played + the single next game):
                   ->team_name ->created_at ->straight_up_result
                   ->points_summary ->game_line ->RH ->WLP  (role code, e.g.
                   "HFW", arrives in RH here and WLP elsewhere)
                   ->over_under_result ->rvng ->team_id
      $games       full-season schedule rows (->team_name ->game_date /
                   ->event_datetime_input ->rvng), used below the next game
      $teamId      our team id (for the last-meeting lookup)
      $teamName    display name
      $accent      team color (defaults to crimson)

    Readability wins that don't fight Marc's format: SU tinted win/loss, a faint
    cover shade on ROLE, RVNG hidden when Z0, last meeting in the NEXT block.
    Membership gate preserved: guests see matchup / date / SU; PF-PA · LINE ·
    ROLE · OU are locked behind login.
--}}
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;

    $glmAccent = $accent ?? '#b3123a';
    $glmLeague = (int) ($league ?? 2);   // 1 = NFL, 2 = CFB
    $glmRows   = collect($teamStats ?? []);

    // Foe name arrives with an "@" for away games and trailing "•" markers.
    $glmFoe = function ($raw) {
        $t = trim((string) $raw);
        $away = str_starts_with($t, '@');
        $clean = trim(preg_replace('/[•·@]+/u', ' ', $t));
        $clean = trim(preg_replace('/\s+/', ' ', $clean));
        $disp = strlen($clean) <= 4 ? strtoupper($clean) : ucwords(strtolower($clean));
        return [$away, $clean, $disp];
    };

    // Role code ("HFW"): site, fav/dog, then the ATS result as the last letter.
    // Depending on the feed the whole code lands in RH, in WLP, or split across
    // RH/DF/WLP — concatenating all three always reassembles it.
    $glmRole = fn ($s) => strtoupper(trim((string) $s->RH.(string) $s->DF.(string) $s->WLP));

    $glmIsPlayed = function ($s) {
        return trim((string) ($s->straight_up_result ?? '')) !== ''
            && trim((string) ($s->points_summary ?? '')) !== '';
    };

    $glmPlayed = $glmRows->filter($glmIsPlayed)->values();
    foreach ($glmPlayed as $s) {
        $s->_d = \Carbon\Carbon::parse($s->created_at)->toDateString();
    }

    // Bye weeks ($byeWeeks, keyed by team_id and loaded page-wide like
    // $matchupStrip). Marc asked for these to be rows: a week with nothing on
    // the card reads as missing data, and the game after it ends up shown as
    // if it were this week's. The date is the week's Tuesday, which sorts
    // ahead of any game played inside the same week.
    $glmByes = collect(($byeWeeks ?? [])[$teamId]['byes'] ?? [])
        ->map(fn ($b, $week) => (object) [
            '_d' => $week,
            '_bye' => true,
            'label' => $b['label'] ?? 'BYE',
        ])->sortBy('_d')->values();

    // Next + schedule come from the schedule feed ($games), taken strictly
    // after the last completed game, so already-played games never reappear.
    // The teamStats "next" row is unreliable — the odds pipeline can leave a
    // placeholder/TBD row dated before the results — so we schedule from
    // $games and only borrow that row's line/role when it is the same foe.
    $glmLastDate = null;
    foreach ($glmPlayed as $s) {
        if ($glmLastDate === null || $s->_d > $glmLastDate) { $glmLastDate = $s->_d; }
    }
    $glmUpcoming = collect($games ?? [])->map(function ($g) {
        $g->_d = \Carbon\Carbon::parse($g->event_datetime_input ?? $g->game_date)->toDateString();
        return $g;
    })->filter(fn ($g) => $glmLastDate === null || $g->_d > $glmLastDate)
      ->sortBy('_d')->values();

    // A bye is behind us once its week has run out, which is not the same as
    // "before the last graded result": grading lags, and splitting on the last
    // result put Carolina's October bye in front of them as next up. The
    // calendar is the authority on a week being over.
    $glmToday    = \Carbon\Carbon::now()->toDateString();
    $glmThisWeek = \App\Services\GameCard\ByeWeeks::weekOf($glmToday);
    $glmByeDone  = fn ($b) => $b->_d < $glmThisWeek
        || ($glmLastDate !== null && $b->_d <= $glmLastDate);

    $glmResults = $glmPlayed->concat($glmByes->filter($glmByeDone))->sortBy('_d')->values();

    $glmFuture   = $glmUpcoming
        ->concat($glmByes->reject($glmByeDone))
        ->sortBy('_d')->values();
    $glmNextGame = $glmFuture->first();
    $glmAhead    = $glmFuture->slice(1)->values();
    $glmNextBye  = $glmNextGame && ! empty($glmNextGame->_bye);

    $glmNorm     = fn ($s) => preg_replace('/[^a-z0-9]/', '', strtolower((string) $s));
    $glmTsNext   = $glmRows->reject($glmIsPlayed)->first();
    $glmNextLine = null;
    $glmNextRole = '';
    if ($glmNextGame && ! $glmNextBye && $glmTsNext) {
        [, $glmA] = $glmFoe($glmNextGame->team_name);
        [, $glmB] = $glmFoe($glmTsNext->team_name);
        if ($glmNorm($glmA) !== '' && $glmNorm($glmA) === $glmNorm($glmB)) {
            $glmNextLine = $glmTsNext->game_line;
            $glmNextRole = $glmRole($glmTsNext);
        }
    }

    $glmTally = function ($rows, $pick) {
        $w = $l = 0;
        foreach ($rows as $r) {
            $v = $pick($r);
            if ($v === 'W') { $w++; } elseif ($v === 'L') { $l++; }
        }
        return $w.'-'.$l;
    };
    $glmOuLetter = function ($s) {
        $t = strtoupper((string) ($s->over_under_result ?? ''));
        if (str_contains($t, 'OV') || preg_match('/\bO\b/', $t)) { return 'W'; }
        if (str_contains($t, 'UN') || preg_match('/\bU\b/', $t)) { return 'L'; }
        return '';
    };
    $suRec  = $glmTally($glmPlayed, fn ($s) => strtoupper((string) $s->straight_up_result));
    $atsRec = $glmTally($glmPlayed, fn ($s) => substr($glmRole($s), -1));
    $ouRec  = $glmTally($glmPlayed, $glmOuLetter);

    // Last meeting vs the next opponent, from the Score Buzz series. A bye has
    // no opponent, so there is no meeting to look up.
    $glmLast = null;
    if ($glmNextGame && ! $glmNextBye && Schema::hasTable('score_buzz_series')) {
        [, $nextClean] = $glmFoe($glmNextGame->team_name);
        $key = preg_replace('/[^a-z0-9]+/', '', strtolower($nextClean));
        if ($key !== '') {
            $glmLast = DB::table('score_buzz_series')
                ->where('team_id', $teamId)->where('league', $glmLeague)->where('played', 1)
                ->whereRaw("LOWER(REGEXP_REPLACE(foe_name,'[^a-zA-Z0-9]','')) = ?", [$key])
                ->orderByDesc('game_date')->first();
        }
    }

    // The RVNG cell is never left empty. Z0 is a real answer in Marc's
    // vocabulary — "zero games in the series the last three years" — and
    // hiding it made a correct value look like missing data. It stays in
    // his own notation, greyed so the live Y/N codes still carry the column.
    // A row we genuinely have nothing for gets a dash, which is a different
    // statement from Z0 and must not look the same.
    $glmRv = function ($v) {
        $v = strtoupper(trim((string) $v));

        if ($v === '') {
            return new \Illuminate\Support\HtmlString(
                '<span class="glm-rv glm-rv-na" title="No revenge rating yet">&ndash;</span>'
            );
        }

        if ($v === 'Z0') {
            return new \Illuminate\Support\HtmlString(
                '<span class="glm-rv glm-rv-z" title="No meeting in the last 3 years">Z0</span>'
            );
        }

        $title = str_starts_with($v, 'Y')
            ? 'Revenge: lost the last ' . substr($v, 1) . ' in this series'
            : (str_starts_with($v, 'N')
                ? 'No revenge: won the last ' . substr($v, 1) . ' in this series'
                : '');

        return new \Illuminate\Support\HtmlString(
            '<span class="glm-rv" title="' . e($title) . '">' . e($v) . '</span>'
        );
    };
@endphp

{{-- Pushed to the <head> (not left inside a card) so the board's auto-refresh,
     which swaps each card's innerHTML, can never strip these styles. --}}
@once
@push('gt-head')
<style>
  .glm{--glm-accent:#b3123a;--glm-win:#1e4e8c;--glm-win-bg:#e6eef7;--glm-loss:#c0561f;--glm-loss-bg:#f6ece3;
    --glm-ink:#1f2a37;--glm-muted:#9aa4af;--glm-line:#e6eaef;--glm-head:#eef1f5;
    background:#fff;border-radius:12px;box-shadow:0 8px 22px rgba(31,42,58,.12);overflow:hidden;
    font-family:"Nunito Sans",-apple-system,Segoe UI,Roboto,Arial,sans-serif;color:var(--glm-ink);margin-bottom:10px;}
  .glm *{box-sizing:border-box;}
  /* width:100% is forced (a site rule otherwise lets the table grow to its
     content and spill OU/RVNG past the ~360px card). Columns sum well under
     the card so the foe column absorbs the rest and nothing clips. */
  .glm .glm-tbl{width:100% !important;max-width:100% !important;border-collapse:collapse;
    table-layout:fixed;font-variant-numeric:tabular-nums;}
  .glm-tbl th{background:var(--glm-head);color:#5a6675;font-size:9px;font-weight:800;letter-spacing:.02em;
    text-transform:uppercase;padding:7px 3px;text-align:center;border-bottom:1px solid var(--glm-line);}
  .glm-tbl th.foe{text-align:left;padding-left:12px;}
  .glm-tbl td{padding:7px 3px;text-align:center;font-size:11.5px;font-weight:700;border-bottom:1px solid var(--glm-line);}
  .glm-tbl th:last-child,.glm-tbl td:last-child{padding-right:8px;}
  /* every column fixed; total ~348px < the ~360px card so the table never
     overflows (a site rule keeps width:100% from shrinking an auto column, so
     we don't rely on it). foe ellipsizes long names. */
  .glm-tbl col.c-foe{width:94px;} .glm-tbl col.c-date{width:36px;} .glm-tbl col.c-su{width:22px;}
  .glm-tbl col.c-pf{width:44px;} .glm-tbl col.c-line{width:32px;} .glm-tbl col.c-role{width:36px;}
  .glm-tbl col.c-ou{width:48px;} .glm-tbl col.c-rv{width:38px;}

  .glm-foe{display:flex;align-items:center;text-align:left;padding-left:12px;min-width:0;}
  .glm-foe .nm{font-weight:800;font-size:12.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  .glm-foe .at{color:var(--glm-muted);font-weight:800;margin-right:1px;}
  .glm-su{font-weight:900;}
  .glm-su.w{color:var(--glm-win);} .glm-su.l{color:var(--glm-loss);}
  .glm-pf .pa{color:var(--glm-muted);}
  .glm-role{font-weight:800;font-size:11px;border-radius:5px;}
  .glm-role.cover{background:var(--glm-win-bg);color:var(--glm-win);}
  .glm-role.nocover{background:var(--glm-loss-bg);color:var(--glm-loss);}
  .glm-role.push{background:#edeef1;color:#5f6675;}
  .glm-ou{font-size:11px;white-space:nowrap;}
  .glm-ou .u{color:var(--glm-loss);} .glm-ou .o{color:var(--glm-win);}
  .glm-rv{font-size:11.5px;font-weight:800;color:var(--glm-ink);white-space:nowrap;}
  .glm-rv-z{color:var(--glm-muted);font-weight:700;}
  .glm-rv-na{color:var(--glm-line);font-weight:700;}
  .glm-lock{color:var(--glm-muted);font-weight:800;text-decoration:none;}
  .glm-lock:hover{color:var(--glm-accent);}

  /* NEXT divider + row */
  tr.glm-div td{background:var(--glm-accent);color:#fff;text-align:left;padding:5px 12px;font-size:10px;font-weight:900;
    letter-spacing:.08em;text-transform:uppercase;}
  tr.glm-next-row td{background:#fbeef1;}
  tr.glm-last td{background:#fbeef1;border-bottom:1px solid var(--glm-line);text-align:left;padding:2px 12px 9px;
    font-size:11px;font-weight:700;color:#5c6774;}
  .glm-last .tag{font-size:8px;font-weight:900;letter-spacing:.05em;color:#8a95a3;text-transform:uppercase;
    border:1px solid #e0c5cd;border-radius:5px;padding:2px 6px;margin-right:5px;}
  .glm-last b{color:var(--glm-ink);}
  .glm-last .mchip{border-radius:5px;padding:1px 6px;font-weight:800;font-size:10px;margin-left:4px;}
  .glm-last .mchip.w,.glm-last .mchip.cov,.glm-last .mchip.ov{background:var(--glm-win-bg);color:var(--glm-win);}
  .glm-last .mchip.l,.glm-last .mchip.nocov,.glm-last .mchip.un{background:var(--glm-loss-bg);color:var(--glm-loss);}

  /* BYE / OPEN week: a row, not a gap. Deliberately flat — no result to tint,
     no line to grade — with the week's own hatching so it reads as a pause in
     the season rather than a game we are missing data for. */
  tr.glm-bye td{background:repeating-linear-gradient(135deg,#f4f6f9 0 6px,#eef1f6 6px 12px);
    color:#7a8696;font-weight:800;}
  tr.glm-bye .glm-foe .nm{letter-spacing:.1em;font-size:11px;color:#6b7788;}
  tr.glm-bye .glm-bye-note{font-weight:700;letter-spacing:0;font-size:10px;color:#9aa4b2;margin-left:6px;
    text-transform:none;}

  /* future rows: quiet, only date + revenge carry */
  tr.glm-future td{color:#8a95a3;font-weight:700;}
  tr.glm-future .glm-foe .nm{font-weight:700;color:#54606d;}

  .glm-foot{display:flex;align-items:center;gap:6px 14px;flex-wrap:wrap;padding:8px 12px;font-size:10px;color:var(--glm-muted);}
  .glm-foot .rec{color:var(--glm-ink);font-weight:800;}
  .glm-foot .rec b{color:var(--glm-accent);}
  .glm-foot .sp{flex:1 1 auto;}
  .glm-foot i{width:8px;height:8px;border-radius:50%;display:inline-block;margin-right:3px;vertical-align:middle;}
</style>
@endpush
@endonce

<div class="glm" style="--glm-accent: {{ $glmAccent }};" data-team="{{ $teamName ?? '' }}">
  {{-- Week/Season glance badges live on the Score Buzz board (weekly/monthly),
       not the per-team card. --}}
  <table class="glm-tbl">
    <colgroup>
      <col class="c-foe"><col class="c-date"><col class="c-su"><col class="c-pf">
      <col class="c-line"><col class="c-role"><col class="c-ou"><col class="c-rv">
    </colgroup>
    <thead>
      <tr>
        <th class="foe">Site/Foe</th><th>Date</th><th>SU</th><th>PF-PA</th>
        <th>Line</th><th>Role</th><th>OU</th><th>RVNG</th>
      </tr>
    </thead>
    <tbody>

      {{-- ---------- RESULTS ---------- --}}
      @foreach ($glmResults as $s)
        @if (! empty($s->_bye))
          <tr class="glm-bye">
            <td>
              <div class="glm-foe">
                <span class="nm">{{ $s->label }}<span class="glm-bye-note">week off</span></span>
              </div>
            </td>
            <td>{{ \Carbon\Carbon::parse($s->_d)->format('m/d') }}</td>
            <td colspan="6"></td>
          </tr>
          @continue
        @endif
        @php
          [$away, $clean, $disp] = $glmFoe($s->team_name);
          $role   = $glmRole($s);
          $su     = strtoupper((string) $s->straight_up_result);
          $atsR   = substr($role, -1);
          $roleCls = $atsR === 'W' ? 'cover' : ($atsR === 'L' ? 'nocover' : ($atsR === 'P' ? 'push' : ''));
          $ou     = strtoupper((string) $s->over_under_result);
          $ouUnder = str_contains($ou, 'UN') || preg_match('/\bU\b/', $ou);
          // Marc: show just O / U (not OVR / Und).
          $ouDisp = str_ireplace(['OVER', 'UNDER', 'OVR', 'UND'], ['O', 'U', 'O', 'U'], (string) $s->over_under_result);
          $rv     = strtoupper(trim((string) ($s->rvng ?? '')));
        @endphp
        <tr>
          <td>
            <div class="glm-foe">
              <span class="nm">@if($away)<span class="at">@</span>@endif{{ $disp }}</span>
            </div>
          </td>
          <td>{{ \Carbon\Carbon::parse($s->created_at)->format('m/d') }}</td>
          <td class="glm-su {{ strtolower($su) }}">{{ $su ?: '–' }}</td>
          @auth
            <td class="glm-pf">{{ $s->points_summary }}</td>
            <td>{{ $s->game_line }}</td>
            <td><span class="glm-role {{ $roleCls }}" style="padding:2px 5px;">{{ $role }}</span></td>
            <td class="glm-ou"><span class="{{ $ouUnder ? 'u' : 'o' }}">{{ $ouDisp }}</span></td>
          @else
            <td colspan="4"><a class="glm-lock" href="{{ route('login') }}?redirect={{ urlencode(request()->url()) }}">🔒 members</a></td>
          @endauth
          <td>{{ $glmRv($rv) }}</td>
        </tr>
      @endforeach

      {{-- ---------- NEXT ---------- --}}
      @if ($glmNextBye)
        {{-- The next thing on this team's card is a week off. Saying so is the
             point: the heading used to sit over the game after it and read as
             if that were this week's, and there is no opponent, no line and no
             forecast behind it. The divider only claims "this week" when the
             bye really is the current one. --}}
        @php $glmByeIsNow = $glmNextGame->_d === $glmThisWeek; @endphp
        <tr class="glm-div"><td colspan="8">Next · {{ $glmByeIsNow ? 'this week' : 'week off' }}</td></tr>
        <tr class="glm-bye">
          <td>
            <div class="glm-foe">
              <span class="nm">{{ $glmNextGame->label }}<span class="glm-bye-note">{{ $glmByeIsNow ? 'no game this week' : 'week off' }}</span></span>
            </div>
          </td>
          <td>{{ \Carbon\Carbon::parse($glmNextGame->_d)->format('m/d') }}</td>
          <td colspan="6"></td>
        </tr>
      @elseif ($glmNextGame)
        @php
          [$naway, $nclean, $ndisp] = $glmFoe($glmNextGame->team_name);
          $nrv = strtoupper(trim((string) ($glmNextGame->rvng ?? '')));
        @endphp
        <tr class="glm-div"><td colspan="8">Next · this week</td></tr>
        <tr class="glm-next-row">
          <td>
            <div class="glm-foe">
              <span class="nm">@if($naway)<span class="at">@</span>@endif{{ $ndisp }}</span>
            </div>
          </td>
          <td>{{ \Carbon\Carbon::parse($glmNextGame->_d)->format('m/d') }}</td>
          <td class="glm-su">–</td>
          <td class="glm-pf">—</td>
          <td>{{ $glmNextLine }}</td>
          <td>{{ $glmNextRole }}</td>
          <td class="glm-ou">—</td>
          <td>{{ $glmRv($nrv) }}</td>
        </tr>
        @if ($glmLast)
          @php
            $lsu  = strtoupper((string) $glmLast->su);
            $lats = strtoupper((string) $glmLast->ats);
            $lou  = strtoupper((string) $glmLast->ou_ats);
            [, , $lfoe] = $glmFoe($glmLast->foe_name);
          @endphp
          <tr class="glm-last"><td colspan="8">
            <span class="tag">Last mtg</span>
            <b>{{ \Carbon\Carbon::parse($glmLast->game_date)->format('m/d/y') }}</b> ·
            {{ ucwords(strtolower($teamName ?? '')) }} <b>{{ (int) $glmLast->team_score }}</b>,
            {{ $lfoe }} <b>{{ (int) $glmLast->foe_score }}</b>
            @auth
              <span class="mchip {{ $lsu === 'W' ? 'w' : 'l' }}">{{ $lsu ?: '–' }}</span>
              @if($lats === 'W')<span class="mchip cov">Cover</span>@elseif($lats === 'L')<span class="mchip nocov">No cover</span>@endif
              @if($lou === 'O')<span class="mchip ov">Over</span>@elseif($lou === 'U')<span class="mchip un">Under</span>@endif
            @endauth
          </td></tr>
        @endif
      @endif

      {{-- ---------- SCHEDULE AHEAD (already excludes played games) ---------- --}}
      @foreach ($glmAhead as $g)
        @if (! empty($g->_bye))
          <tr class="glm-bye">
            <td>
              <div class="glm-foe">
                <span class="nm">{{ $g->label }}<span class="glm-bye-note">week off</span></span>
              </div>
            </td>
            <td>{{ \Carbon\Carbon::parse($g->_d)->format('m/d') }}</td>
            <td colspan="6"></td>
          </tr>
          @continue
        @endif
        @php
          [$away, $clean, $disp] = $glmFoe($g->team_name);
          $rv   = strtoupper(trim((string) ($g->rvng ?? '')));
        @endphp
        <tr class="glm-future">
          <td>
            <div class="glm-foe">
              <span class="nm">@if($away)<span class="at">@</span>@endif{{ $disp }}</span>
            </div>
          </td>
          <td>{{ \Carbon\Carbon::parse($g->_d)->format('m/d') }}</td>
          <td></td><td></td><td></td><td></td><td></td>
          <td>{{ $glmRv($rv) }}</td>
        </tr>
      @endforeach

    </tbody>
  </table>

  <div class="glm-foot">
    <span class="rec">SU <b>{{ $suRec }}</b></span>
    <span class="rec">ATS <b>{{ $atsRec }}</b></span>
    <span class="rec">O/U <b>{{ $ouRec }}</b></span>
    <span class="sp"></span>
    <span><i style="background:var(--glm-win)"></i>Cover/Over</span>
    <span><i style="background:var(--glm-loss)"></i>No cover/Under</span>
  </div>
</div>
