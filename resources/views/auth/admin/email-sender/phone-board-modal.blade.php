{{-- Phone board: one table — rows 1–4 + optional extras (same columns: Team, Line, Foe, Home, Favs, Away, Dogs, Play, St). --}}
@php
  $g2 = $g2 ?? [];
  $teamsUrlsByFormat = [
    'NBA4core' => route('nba4.getTeams'),
    'CFB4core' => route('cfb4.getTeams'),
    'NFL4core' => route('nfl4.getTeams'),
    'CBB4core' => route('cbb4.getTeams'),
  ];
  $extraRows = old('google_2_phone_extra', $g2['s2_phone_extra'] ?? []);
  if (! is_array($extraRows)) {
      $extraRows = [];
  }
  $nextExtraIdx = 0;
  foreach (array_keys($extraRows) as $k) {
      if (is_int($k) || ctype_digit((string) $k)) {
          $nextExtraIdx = max($nextExtraIdx, (int) $k + 1);
      }
  }
@endphp
<div class="modal fade email-phone-board-modal" id="emailGooglePhoneBoardModal" tabindex="-1" aria-labelledby="emailGooglePhoneBoardModalTitle" aria-hidden="true" data-bs-backdrop="static" data-teams-urls="@json($teamsUrlsByFormat)" data-next-extra-index="{{ (int) $nextExtraIdx }}">
  <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
    <div class="modal-content border-2 border-dark">
      <div class="modal-header email-phone-board-modal-header py-2">
        <h5 class="modal-title fw-bold" id="emailGooglePhoneBoardModalTitle">Section 2 phone board</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body email-phone-board-modal-body">
        <p class="small text-muted mb-2">Teams follow the <strong>Sport banner</strong> (NBA / CFB / NFL / CBB). One <strong>horizontal row</strong> per record; pick a team for its logo or use Custom.</p>

        <div class="mb-3">
          <label class="form-label small mb-0 fw-semibold text-secondary">Band <small class="text-muted fw-normal">(header text, e.g. Atlantic)</small></label>
          <input type="text" form="customEmailSendForm" class="form-control form-control-sm" name="google_2_phone_band" id="google_2_phone_band" maxlength="80" value="{{ old('google_2_phone_band', $g2['s2_phone_band'] ?? 'Atlantic') }}">
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
          <p class="small fw-bold text-secondary mb-0">Phone board <small class="text-muted fw-normal">(rows 1–4 + optional extra rows)</small></p>
          <button type="button" class="btn btn-sm btn-outline-primary" id="phoneBoardExtraAddBtn">+ Add row</button>
        </div>
        <div class="table-responsive mb-0">
          <table class="table table-sm table-bordered align-middle ec-pb-board-table mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col" class="text-muted text-center" style="width:2.5rem;">#</th>
                <th scope="col">Team</th>
                <th scope="col" style="width:4rem;">Line</th>
                <th scope="col">Foe</th>
                <th scope="col" style="width:3.25rem;">Home</th>
                <th scope="col" style="width:3.25rem;">Favs</th>
                <th scope="col" style="width:3.25rem;">Away</th>
                <th scope="col" style="width:3.25rem;">Dogs</th>
                <th scope="col">Play</th>
                <th scope="col" style="width:7rem;">St</th>
                <th scope="col" class="text-center text-muted" style="width:2.75rem;" title="Clear rows 1–4 or delete an extra row">Del</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-muted small fw-semibold align-middle">1</td>
                @php
                  $suf = 'row1_team';
                  $base = 'google_2_phone_'.$suf;
                  $abbr = old($base, $g2['s2_phone_'.$suf] ?? '');
                  $logo = old($base.'_logo', $g2['s2_phone_'.$suf.'_logo'] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r1_line" id="google_2_phone_r1_line" maxlength="40" value="{{ old('google_2_phone_r1_line', $g2['s2_phone_r1_line'] ?? '-') }}">
                </td>
                @php
                  $suf = 'row1_foe';
                  $base = 'google_2_phone_'.$suf;
                  $abbr = old($base, $g2['s2_phone_'.$suf] ?? '');
                  $logo = old($base.'_logo', $g2['s2_phone_'.$suf.'_logo'] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r1_home" id="google_2_phone_r1_home" maxlength="40" value="{{ old('google_2_phone_r1_home', $g2['s2_phone_r1_home'] ?? ($g2['manual_yday_left'] ?? '-')) }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r1_favs" id="google_2_phone_r1_favs" maxlength="40" value="{{ old('google_2_phone_r1_favs', $g2['s2_phone_r1_favs'] ?? ($g2['manual_yday_left'] ?? '-')) }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r1_away" id="google_2_phone_r1_away" maxlength="40" value="{{ old('google_2_phone_r1_away', $g2['s2_phone_r1_away'] ?? ($g2['manual_yday_right'] ?? '-')) }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r1_dogs" id="google_2_phone_r1_dogs" maxlength="40" value="{{ old('google_2_phone_r1_dogs', $g2['s2_phone_r1_dogs'] ?? ($g2['manual_yday_right'] ?? '-')) }}">
                </td>
                @php
                  $suf = 'r1_play';
                  $base = 'google_2_phone_'.$suf;
                  $logoKey = 's2_phone_'.$suf.'_logo';
                  $abbr = old($base, $g2['s2_phone_r1_play'] ?? 'BRK');
                  $logo = old($base.'_logo', $g2[$logoKey] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                @include('auth.admin.email-sender._phone_board_st_cell', ['suffix' => 'r1_st', 'g2' => $g2])
                <td class="ec-pb-td p-1 align-middle text-center">
                  <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 phone-board-fixed-row-clear" data-phone-row="1" title="Clear row 1" aria-label="Clear row 1">
                    <i class="bi bi-trash" aria-hidden="true"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td class="text-muted small fw-semibold align-middle">2</td>
                @php
                  $suf = 'row2_team';
                  $base = 'google_2_phone_'.$suf;
                  $abbr = old($base, $g2['s2_phone_'.$suf] ?? '');
                  $logo = old($base.'_logo', $g2['s2_phone_'.$suf.'_logo'] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r2_line" id="google_2_phone_r2_line" maxlength="40" value="{{ old('google_2_phone_r2_line', $g2['s2_phone_r2_line'] ?? '-') }}">
                </td>
                @php
                  $suf = 'row2_foe';
                  $base = 'google_2_phone_'.$suf;
                  $abbr = old($base, $g2['s2_phone_'.$suf] ?? '');
                  $logo = old($base.'_logo', $g2['s2_phone_'.$suf.'_logo'] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r2_home" id="google_2_phone_r2_home" maxlength="40" value="{{ old('google_2_phone_r2_home', $g2['s2_phone_r2_home'] ?? ($g2['manual_ytd_left'] ?? '-')) }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r2_favs" id="google_2_phone_r2_favs" maxlength="40" value="{{ old('google_2_phone_r2_favs', $g2['s2_phone_r2_favs'] ?? ($g2['manual_ytd_left'] ?? '-')) }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r2_away" id="google_2_phone_r2_away" maxlength="40" value="{{ old('google_2_phone_r2_away', $g2['s2_phone_r2_away'] ?? ($g2['manual_ytd_right'] ?? '-')) }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r2_dogs" id="google_2_phone_r2_dogs" maxlength="40" value="{{ old('google_2_phone_r2_dogs', $g2['s2_phone_r2_dogs'] ?? ($g2['manual_ytd_right'] ?? '-')) }}">
                </td>
                @php
                  $suf = 'r2_play';
                  $base = 'google_2_phone_'.$suf;
                  $logoKey = 's2_phone_'.$suf.'_logo';
                  $abbr = old($base, $g2['s2_phone_r2_play'] ?? 'BOS');
                  $logo = old($base.'_logo', $g2[$logoKey] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                @include('auth.admin.email-sender._phone_board_st_cell', ['suffix' => 'r2_st', 'g2' => $g2])
                <td class="ec-pb-td p-1 align-middle text-center">
                  <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 phone-board-fixed-row-clear" data-phone-row="2" title="Clear row 2" aria-label="Clear row 2">
                    <i class="bi bi-trash" aria-hidden="true"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td class="text-muted small fw-semibold align-middle">3</td>
                @php
                  $suf = 'row3_team';
                  $base = 'google_2_phone_'.$suf;
                  $abbr = old($base, $g2['s2_phone_'.$suf] ?? '');
                  $logo = old($base.'_logo', $g2['s2_phone_'.$suf.'_logo'] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r3_line" id="google_2_phone_r3_line" maxlength="40" value="{{ old('google_2_phone_r3_line', $g2['s2_phone_r3_line'] ?? 'NP') }}">
                </td>
                @php
                  $suf = 'row3_foe';
                  $base = 'google_2_phone_'.$suf;
                  $abbr = old($base, $g2['s2_phone_'.$suf] ?? '');
                  $logo = old($base.'_logo', $g2['s2_phone_'.$suf.'_logo'] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r3_home" id="google_2_phone_r3_home" maxlength="40" value="{{ old('google_2_phone_r3_home', $g2['s2_phone_r3_home'] ?? '-') }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r3_favs" id="google_2_phone_r3_favs" maxlength="40" value="{{ old('google_2_phone_r3_favs', $g2['s2_phone_r3_favs'] ?? '-') }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r3_away" id="google_2_phone_r3_away" maxlength="40" value="{{ old('google_2_phone_r3_away', $g2['s2_phone_r3_away'] ?? '-') }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r3_dogs" id="google_2_phone_r3_dogs" maxlength="40" value="{{ old('google_2_phone_r3_dogs', $g2['s2_phone_r3_dogs'] ?? '-') }}">
                </td>
                @php
                  $suf = 'r3_play';
                  $base = 'google_2_phone_'.$suf;
                  $logoKey = 's2_phone_'.$suf.'_logo';
                  $abbr = old($base, $g2['s2_phone_r3_play'] ?? 'CHI');
                  $logo = old($base.'_logo', $g2[$logoKey] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                @include('auth.admin.email-sender._phone_board_st_cell', ['suffix' => 'r3_st', 'g2' => $g2])
                <td class="ec-pb-td p-1 align-middle text-center">
                  <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 phone-board-fixed-row-clear" data-phone-row="3" title="Clear row 3" aria-label="Clear row 3">
                    <i class="bi bi-trash" aria-hidden="true"></i>
                  </button>
                </td>
              </tr>
              <tr>
                <td class="text-muted small fw-semibold align-middle">4</td>
                @php
                  $suf = 'row4_team';
                  $base = 'google_2_phone_'.$suf;
                  $abbr = old($base, $g2['s2_phone_'.$suf] ?? '');
                  $logo = old($base.'_logo', $g2['s2_phone_'.$suf.'_logo'] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r4_line" id="google_2_phone_r4_line" maxlength="40" value="{{ old('google_2_phone_r4_line', $g2['s2_phone_r4_line'] ?? '+13') }}">
                </td>
                @php
                  $suf = 'row4_foe';
                  $base = 'google_2_phone_'.$suf;
                  $abbr = old($base, $g2['s2_phone_'.$suf] ?? '');
                  $logo = old($base.'_logo', $g2['s2_phone_'.$suf.'_logo'] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r4_home" id="google_2_phone_r4_home" maxlength="40" value="{{ old('google_2_phone_r4_home', $g2['s2_phone_r4_home'] ?? '-') }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r4_favs" id="google_2_phone_r4_favs" maxlength="40" value="{{ old('google_2_phone_r4_favs', $g2['s2_phone_r4_favs'] ?? '-') }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r4_away" id="google_2_phone_r4_away" maxlength="40" value="{{ old('google_2_phone_r4_away', $g2['s2_phone_r4_away'] ?? '-') }}">
                </td>
                <td class="ec-pb-td p-1 align-middle">
                  <input type="text" form="customEmailSendForm" class="form-control form-control-sm py-0 px-1" name="google_2_phone_r4_dogs" id="google_2_phone_r4_dogs" maxlength="40" value="{{ old('google_2_phone_r4_dogs', $g2['s2_phone_r4_dogs'] ?? '-') }}">
                </td>
                @php
                  $suf = 'r4_play';
                  $base = 'google_2_phone_'.$suf;
                  $logoKey = 's2_phone_'.$suf.'_logo';
                  $abbr = old($base, $g2['s2_phone_r4_play'] ?? 'NYK');
                  $logo = old($base.'_logo', $g2[$logoKey] ?? '');
                @endphp
                @include('auth.admin.email-sender._phone_board_team_cell', ['idBase' => $base, 'nameTeam' => $base, 'nameLogo' => $base.'_logo', 'abbr' => $abbr, 'logo' => $logo, 'thumbId' => 'thumb_'.$base])
                @include('auth.admin.email-sender._phone_board_st_cell', ['suffix' => 'r4_st', 'g2' => $g2])
                <td class="ec-pb-td p-1 align-middle text-center">
                  <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 phone-board-fixed-row-clear" data-phone-row="4" title="Clear row 4" aria-label="Clear row 4">
                    <i class="bi bi-trash" aria-hidden="true"></i>
                  </button>
                </td>
              </tr>
            </tbody>
            <tbody id="phone-board-extra-tbody">
              @foreach($extraRows as $xi => $row)
                @if(is_array($row))
                  @include('auth.admin.email-sender._phone_board_extra_row', ['idx' => (int) $xi, 'row' => $row, 'g2' => $g2])
                @endif
              @endforeach
            </tbody>
          </table>
        </div>

        <template id="phone-board-extra-row-template">
          @include('auth.admin.email-sender._phone_board_extra_row', ['idx' => 999999, 'row' => [], 'g2' => []])
        </template>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Done</button>
      </div>
    </div>
  </div>
</div>
