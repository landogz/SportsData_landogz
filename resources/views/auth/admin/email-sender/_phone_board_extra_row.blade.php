{{-- One <tr> for optional extra board row (# + same data columns as 1–4 + Del). --}}
@php
  $row = isset($row) && is_array($row) ? $row : [];
  $pfx = 'google_2_phone_extra['.(int) $idx.']';
  $idP = 'google_2_phone_extra_'.(int) $idx;
  $oldDot = 'google_2_phone_extra.'.(int) $idx;
  $teamAbbr = old($oldDot.'.team', $row['team'] ?? '');
  $teamLogo = old($oldDot.'.team_logo', $row['team_logo'] ?? '');
  $foeAbbr = old($oldDot.'.foe', $row['foe'] ?? '');
  $foeLogo = old($oldDot.'.foe_logo', $row['foe_logo'] ?? '');
  $playAbbr = old($oldDot.'.play', $row['play'] ?? '');
  $playLogo = old($oldDot.'.play_logo', $row['play_logo'] ?? '');
  $rawSt = (string) old($oldDot.'.st', $row['st'] ?? 'trash.png');
  $normalizeSt = function ($v) {
      $v = trim((string) $v);
      if ($v === '🗑' || $v === '🗑️') {
          return 'trash.png';
      }
      if ($v === '💰') {
          return 'money.png';
      }
      if (preg_match('/^[a-z0-9_.-]+\.png$/i', $v)) {
          return $v;
      }

      return '__emoji__';
  };
  $stNorm = $normalizeSt($rawSt);
@endphp
<tr class="phone-board-extra-row" data-extra-index="{{ (int) $idx }}">
  <td class="text-muted small fw-semibold align-middle text-center ec-pb-extra-row-num">{{ (int) $idx === 999999 ? '—' : ((int) $idx + 5) }}</td>
  @include('auth.admin.email-sender._phone_board_team_cell', [
    'idBase' => $idP.'_team',
    'nameTeam' => $pfx.'[team]',
    'nameLogo' => $pfx.'[team_logo]',
    'abbr' => $teamAbbr,
    'logo' => $teamLogo,
    'thumbId' => 'thumb_'.$idP.'_team',
  ])
  <td class="ec-pb-td p-1 align-middle">
    <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="{{ $pfx }}[line]" id="{{ $idP }}_line" maxlength="40" value="{{ old($oldDot.'.line', $row['line'] ?? '') }}">
  </td>
  @include('auth.admin.email-sender._phone_board_team_cell', [
    'idBase' => $idP.'_foe',
    'nameTeam' => $pfx.'[foe]',
    'nameLogo' => $pfx.'[foe_logo]',
    'abbr' => $foeAbbr,
    'logo' => $foeLogo,
    'thumbId' => 'thumb_'.$idP.'_foe',
  ])
  <td class="ec-pb-td p-1 align-middle">
    <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="{{ $pfx }}[home]" id="{{ $idP }}_home" maxlength="40" value="{{ old($oldDot.'.home', $row['home'] ?? '') }}">
  </td>
  <td class="ec-pb-td p-1 align-middle">
    <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="{{ $pfx }}[favs]" id="{{ $idP }}_favs" maxlength="40" value="{{ old($oldDot.'.favs', $row['favs'] ?? '') }}">
  </td>
  <td class="ec-pb-td p-1 align-middle">
    <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="{{ $pfx }}[away]" id="{{ $idP }}_away" maxlength="40" value="{{ old($oldDot.'.away', $row['away'] ?? '') }}">
  </td>
  <td class="ec-pb-td p-1 align-middle">
    <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="{{ $pfx }}[dogs]" id="{{ $idP }}_dogs" maxlength="40" value="{{ old($oldDot.'.dogs', $row['dogs'] ?? '') }}">
  </td>
  @include('auth.admin.email-sender._phone_board_team_cell', [
    'idBase' => $idP.'_play',
    'nameTeam' => $pfx.'[play]',
    'nameLogo' => $pfx.'[play_logo]',
    'abbr' => $playAbbr,
    'logo' => $playLogo,
    'thumbId' => 'thumb_'.$idP.'_play',
  ])
  <td class="ec-pb-td p-1 align-middle text-nowrap">
    <div class="d-flex align-items-center gap-1 flex-nowrap">
      <select class="form-select form-select-sm email-phone-st-select ec-pb-st-select" form="customEmailSendForm" data-st-hidden="{{ $idP }}_st" data-st-thumb="thumb_{{ $idP }}_st" data-st-emoji="emoji_{{ $idP }}_st">
        <option value="trash.png" {{ $stNorm === 'trash.png' ? 'selected' : '' }}>Trash</option>
        <option value="money.png" {{ $stNorm === 'money.png' ? 'selected' : '' }}>Money</option>
        <option value="push.png" {{ $stNorm === 'push.png' ? 'selected' : '' }}>Push</option>
        <option value="down_.png" {{ $stNorm === 'down_.png' ? 'selected' : '' }}>OVR</option>
        <option value="up_.png" {{ $stNorm === 'up_.png' ? 'selected' : '' }}>UND</option>
        <option value="__emoji__" {{ $stNorm === '__emoji__' ? 'selected' : '' }}>Emoji</option>
      </select>
      <img src="" alt="" id="thumb_{{ $idP }}_st" width="28" height="28" class="rounded border bg-white flex-shrink-0 email-phone-st-thumb" style="object-fit:contain;display:none;">
    </div>
    <input type="hidden" form="customEmailSendForm" name="{{ $pfx }}[st]" id="{{ $idP }}_st" value="{{ e($rawSt) }}">
    <input type="text" class="form-control form-control-sm mt-1 py-0 px-1 email-phone-st-emoji {{ $stNorm === '__emoji__' ? '' : 'd-none' }}" form="customEmailSendForm" id="emoji_{{ $idP }}_st" placeholder="🗑" maxlength="40" value="{{ $stNorm === '__emoji__' ? e($rawSt) : '' }}">
  </td>
  <td class="ec-pb-td p-1 align-middle text-center">
    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 phone-board-extra-remove" title="Delete this row" aria-label="Delete this phone board row">
      <i class="bi bi-trash" aria-hidden="true"></i>
      <span class="visually-hidden">Delete row</span>
    </button>
  </td>
</tr>
