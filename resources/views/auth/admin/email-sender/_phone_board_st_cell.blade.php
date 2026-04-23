{{-- Table cell: status dropdown + thumb + hidden + emoji. --}}
@php
  $base = 'google_2_phone_'.$suffix;
  $sKey = 's2_phone_'.$suffix;
  $raw = (string) old($base, $g2[$sKey] ?? 'trash.png');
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
  $stNorm = $normalizeSt($raw);
@endphp
<td class="ec-pb-td p-1 align-middle text-nowrap">
  <div class="d-flex align-items-center gap-1 flex-nowrap">
    <select class="form-select form-select-sm email-phone-st-select ec-pb-st-select" form="customEmailSendForm" data-st-hidden="{{ $base }}" data-st-thumb="thumb_{{ $base }}" data-st-emoji="emoji_{{ $base }}">
      <option value="trash.png" {{ $stNorm === 'trash.png' ? 'selected' : '' }}>Trash</option>
      <option value="money.png" {{ $stNorm === 'money.png' ? 'selected' : '' }}>Money</option>
      <option value="push.png" {{ $stNorm === 'push.png' ? 'selected' : '' }}>Push</option>
      <option value="down_.png" {{ $stNorm === 'down_.png' ? 'selected' : '' }}>OVR</option>
      <option value="up_.png" {{ $stNorm === 'up_.png' ? 'selected' : '' }}>UND</option>
      <option value="__emoji__" {{ $stNorm === '__emoji__' ? 'selected' : '' }}>Emoji</option>
    </select>
    <img src="" alt="" id="thumb_{{ $base }}" width="28" height="28" class="rounded border bg-white flex-shrink-0 email-phone-st-thumb" style="object-fit:contain;display:none;">
  </div>
  <input type="hidden" form="customEmailSendForm" name="{{ $base }}" id="{{ $base }}" value="{{ e($raw) }}">
  <input type="text" class="form-control form-control-sm mt-1 py-0 px-1 email-phone-st-emoji {{ $stNorm === '__emoji__' ? '' : 'd-none' }}" form="customEmailSendForm" id="emoji_{{ $base }}" placeholder="🗑" maxlength="40" value="{{ $stNorm === '__emoji__' ? e($raw) : '' }}">
</td>
