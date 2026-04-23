{{-- Table cell: team dropdown + logo thumb + hidden abbr/logo + custom text. --}}
@php
  $thumbId = $thumbId ?? ('thumb_'.$idBase);
@endphp
<td class="ec-pb-td p-1 align-middle text-nowrap">
  <div class="d-flex align-items-center gap-1 flex-nowrap">
    <select class="form-select form-select-sm email-phone-team-select ec-pb-team-select" form="customEmailSendForm" data-abbr-input="{{ $idBase }}" data-logo-input="{{ $idBase }}_logo" data-thumb-id="{{ $thumbId }}">
      <option value="">—</option>
    </select>
    <img src="" alt="" id="{{ $thumbId }}" width="28" height="28" class="rounded border bg-white flex-shrink-0 email-phone-team-thumb" style="object-fit:contain;display:none;">
  </div>
  <input type="hidden" form="customEmailSendForm" name="{{ $nameTeam }}" id="{{ $idBase }}" value="{{ e($abbr) }}">
  <input type="hidden" form="customEmailSendForm" name="{{ $nameLogo }}" id="{{ $idBase }}_logo" value="{{ e($logo) }}">
  <input type="text" class="form-control form-control-sm mt-1 py-0 px-1 email-phone-team-custom d-none" form="customEmailSendForm" id="custom_{{ $idBase }}" placeholder="Custom" maxlength="24" autocomplete="off">
</td>
