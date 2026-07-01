@php
  $rr = config('email_romper_room');
  $buzzing = $buzzing ?? null;
  $resultsCenter = $resultsCenter ?? app(\App\Services\Email\ResultsCenterDataService::class)->get();
@endphp
@include('emails.romper-room.partials.styles')

<div class="email-container" style="max-width:1200px;margin:0 auto;font-family:Arial,Helvetica,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin-bottom:8px;">
    <tr>
      <td align="center" style="padding:8px 0;">
        <span style="font-family:'Oswald',Arial,sans-serif;font-size:18px;font-weight:700;color:#001E5F;letter-spacing:0.04em;">SportsData Romper Room</span>
      </td>
    </tr>
  </table>

  <table class="four-col" width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;table-layout:fixed;width:100%;">
    <tbody>
      <tr>
        @include('emails.romper-room.partials.col1-sidebar')
        @include('emails.romper-room.partials.col2-content')
        @include('emails.romper-room.partials.col3-marquee')
        @include('emails.romper-room.partials.col4-updates')
      </tr>
    </tbody>
  </table>

  <table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" style="border-collapse:collapse;margin-top:12px;">
    <tr>
      <td align="center" style="padding:8px;font-family:Arial,sans-serif;font-size:9px;color:#888;">
        &copy; {{ date('Y') }} SportsData.com &mdash; Playbook SDXperts
      </td>
    </tr>
  </table>
</div>
